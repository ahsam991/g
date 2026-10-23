<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Home or international student. International fields (country of residence, passport, passport
 * expiry, English tests) already exist. This adds the type and the UK-specific home fields.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('candidates', function (Blueprint $table) {
            $table->string('student_type', 20)->nullable()->after('nationality')->index();
            $table->string('uk_postcode', 12)->nullable()->after('student_type');
            $table->string('settlement_status', 60)->nullable()->after('uk_postcode');
            $table->string('share_code', 20)->nullable()->after('settlement_status');
        });
    }

    public function down(): void
    {
        Schema::table('candidates', function (Blueprint $table) {
            $table->dropIndex(['student_type']);
            $table->dropColumn(['student_type', 'uk_postcode', 'settlement_status', 'share_code']);
        });
    }
};
