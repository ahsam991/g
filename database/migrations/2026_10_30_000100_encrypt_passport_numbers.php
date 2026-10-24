<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Passport numbers are stored encrypted (the build plan's security rule). Exact-match lookups
 * (search, duplicate checks) use passport_hash, a keyed hash of the normalised number.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('candidates', function (Blueprint $table) {
            $table->dropIndex(['passport_number']);
        });
        Schema::table('candidates', function (Blueprint $table) {
            $table->text('passport_number')->nullable()->change();
            $table->char('passport_hash', 64)->nullable()->after('passport_number')->index();
        });

        DB::table('candidates')->whereNotNull('passport_number')->orderBy('id')->each(function ($row) {
            $plain = strtoupper(trim((string) $row->passport_number));
            DB::table('candidates')->where('id', $row->id)->update([
                'passport_number' => $plain === '' ? null : Crypt::encryptString($plain),
                'passport_hash' => $plain === '' ? null : hash_hmac('sha256', $plain, (string) config('app.key')),
            ]);
        });
    }

    public function down(): void
    {
        DB::table('candidates')->whereNotNull('passport_number')->orderBy('id')->each(function ($row) {
            DB::table('candidates')->where('id', $row->id)->update(['passport_number' => Crypt::decryptString($row->passport_number)]);
        });
        Schema::table('candidates', function (Blueprint $table) {
            $table->dropIndex(['passport_hash']);
            $table->dropColumn('passport_hash');
        });
        Schema::table('candidates', function (Blueprint $table) {
            $table->string('passport_number', 40)->nullable()->change();
            $table->index('passport_number');
        });
    }
};
