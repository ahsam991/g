<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Schema for the 23 December 2026 CRM issue report (CRM-006 and CRM-008). */
return new class extends Migration
{
    public function up(): void
    {
        // e.g. "UKVI IELTS" on an English test, or "HSC" on a transcript.
        Schema::table('candidate_documents', function (Blueprint $table) {
            $table->string('subtype', 60)->nullable()->after('document_type_id');
        });

        // The uploaded certificate that proves the record.
        foreach (['qualifications', 'english_tests'] as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->foreignId('candidate_document_id')->nullable()->after('candidate_id')
                    ->constrained('candidate_documents')->nullOnDelete();
            });
        }

        // decimal(4,2) stops at 99.99, but TOEFL scores go up to 120.
        Schema::table('english_tests', function (Blueprint $table) {
            $table->decimal('overall', 5, 2)->nullable()->change();
        });

        DB::table('document_types')
            ->whereIn('slug', ['passport', 'english-test', 'medical-certificate', 'photograph'])
            ->update(['has_expiry' => true]);

        // Wording is only replaced where the admin has not already changed it.
        DB::table('document_types')->where('slug', 'english-test')->where('name', 'IELTS / TOEFL Score')
            ->update(['name' => 'English Test (IELTS / TOEFL / PTE / MOI)']);
        DB::table('document_types')->where('slug', 'academic-certificate')->where('description', 'Highest academic qualification certificate')
            ->update(['description' => 'The award itself, e.g. SSC, HSC or degree certificate. Not the mark sheet.']);
        DB::table('document_types')->where('slug', 'academic-transcript')->where('description', 'Official transcript from your institution')
            ->update(['description' => 'The mark sheet listing subjects and grades. Not the certificate.']);
    }

    public function down(): void
    {
        foreach (['qualifications', 'english_tests'] as $name) {
            Schema::table($name, fn (Blueprint $table) => $table->dropConstrainedForeignId('candidate_document_id'));
        }

        Schema::table('candidate_documents', fn (Blueprint $table) => $table->dropColumn('subtype'));
    }
};
