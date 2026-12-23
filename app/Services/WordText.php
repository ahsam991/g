<?php

namespace App\Services;

use DOMDocument;
use DOMXPath;
use ZipArchive;

/** Reads the plain text of a .docx file so staff can check it without downloading it. */
class WordText
{
    /** Unpacked size limit. Stops a small file that expands to gigabytes. */
    private const MAX_BYTES = 10 * 1024 * 1024;

    private const NAMESPACE = 'http://schemas.openxmlformats.org/wordprocessingml/2006/main';

    /** @return array<int, string>|null null when the file cannot be read */
    public function paragraphs(string $path): ?array
    {
        $zip = new ZipArchive;
        if ($zip->open($path, ZipArchive::RDONLY) !== true) {
            return null;
        }

        $stat = $zip->statName('word/document.xml');
        $xml = $stat && $stat['size'] <= self::MAX_BYTES ? $zip->getFromName('word/document.xml', self::MAX_BYTES) : false;
        $zip->close();

        // Word never writes a DOCTYPE, so one here means a crafted file.
        if ($xml === false || str_contains($xml, '<!DOCTYPE')) {
            return null;
        }

        $dom = new DOMDocument;
        if (! @$dom->loadXML($xml, LIBXML_NONET)) {
            return null;
        }

        $xpath = new DOMXPath($dom);
        $xpath->registerNamespace('w', self::NAMESPACE);
        $lines = [];

        foreach ($xpath->query('//w:p') as $paragraph) {
            $line = '';
            foreach ($xpath->query('.//w:t | .//w:tab | .//w:br', $paragraph) as $node) {
                $line .= $node->localName === 't' ? $node->textContent : ' ';
            }
            if (trim($line) !== '') {
                $lines[] = trim($line);
            }
        }

        return $lines;
    }
}
