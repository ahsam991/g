<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('document_types', function (Blueprint $table) {
            $table->string('applies_to', 20)->default('both')->after('allowed_mimes');
            $table->boolean('has_expiry')->default(false)->after('applies_to');
        });

        Schema::table('candidate_documents', function (Blueprint $table) {
            $table->string('original_name', 255)->nullable()->after('file_name');
        });

        // The old file_name held the client's own filename. Keep it for display; new uploads store the renamed file.
        DB::table('candidate_documents')->whereNull('original_name')->update(['original_name' => DB::raw('file_name')]);
    }

    public function down(): void
    {
        Schema::table('candidate_documents', function (Blueprint $table) {
            $table->dropColumn('original_name');
        });

        Schema::table('document_types', function (Blueprint $table) {
            $table->dropColumn(['applies_to', 'has_expiry']);
        });
    }
};
