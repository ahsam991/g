<?php

namespace App\Services;

use RuntimeException;

/**
 * Chunked AES-256-CBC with HMAC-SHA256 for backup files, so a whole database never has to fit in memory.
 *
 * Keys come from APP_KEY through HKDF, with a label of its own, so backup encryption never reuses the
 * key that encrypts sessions and cookies. A backup copied off the server is useless without the app key.
 *
 * File layout: MAGIC, then repeated [4-byte length][16-byte IV][32-byte HMAC][ciphertext].
 */
class BackupCipher
{
    private const MAGIC = "GCBK1\n";

    private const CHUNK = 1048576;

    private const CIPHER = 'aes-256-cbc';

    public function encryptFile(string $source, string $destination): void
    {
        [$encKey, $macKey] = $this->keys();
        $in = fopen($source, 'rb');
        $out = fopen($destination, 'wb');
        if ($in === false || $out === false) {
            throw new RuntimeException('Backup file could not be opened for encryption.');
        }

        fwrite($out, self::MAGIC);
        while (! feof($in)) {
            $plain = fread($in, self::CHUNK);
            if ($plain === false || $plain === '') {
                break;
            }
            $iv = random_bytes(16);
            $cipher = openssl_encrypt($plain, self::CIPHER, $encKey, OPENSSL_RAW_DATA, $iv);
            $mac = hash_hmac('sha256', $iv.$cipher, $macKey, true);
            fwrite($out, pack('N', strlen($cipher)).$iv.$mac.$cipher);
        }

        fclose($in);
        fclose($out);
    }

    public function decryptFile(string $source, string $destination): void
    {
        [$encKey, $macKey] = $this->keys();
        $in = fopen($source, 'rb');
        $out = fopen($destination, 'wb');
        if ($in === false || $out === false) {
            throw new RuntimeException('Backup file could not be opened for decryption.');
        }

        if (fread($in, strlen(self::MAGIC)) !== self::MAGIC) {
            throw new RuntimeException('Not an encrypted backup file.');
        }

        while (! feof($in)) {
            $header = fread($in, 4 + 16 + 32);
            if ($header === false || $header === '') {
                break;
            }
            if (strlen($header) !== 52) {
                throw new RuntimeException('Backup file is truncated.');
            }
            $length = unpack('N', substr($header, 0, 4))[1];
            $iv = substr($header, 4, 16);
            $mac = substr($header, 20, 32);
            $cipher = $length > 0 ? fread($in, $length) : '';

            if (! hash_equals(hash_hmac('sha256', $iv.$cipher, $macKey, true), $mac)) {
                throw new RuntimeException('Backup failed its integrity check. It may be corrupt, or APP_KEY may have changed.');
            }

            $plain = openssl_decrypt($cipher, self::CIPHER, $encKey, OPENSSL_RAW_DATA, $iv);
            if ($plain === false) {
                throw new RuntimeException('Backup could not be decrypted.');
            }
            fwrite($out, $plain);
        }

        fclose($in);
        fclose($out);
    }

    /** @return array{0: string, 1: string} encryption key and MAC key */
    private function keys(): array
    {
        $appKey = (string) config('app.key');
        if (str_starts_with($appKey, 'base64:')) {
            $appKey = base64_decode(substr($appKey, 7), true) ?: '';
        }
        if ($appKey === '') {
            throw new RuntimeException('APP_KEY is not set; backups cannot be encrypted.');
        }

        return [
            hash_hkdf('sha256', $appKey, 32, 'backup-encryption'),
            hash_hkdf('sha256', $appKey, 32, 'backup-mac'),
        ];
    }
}
