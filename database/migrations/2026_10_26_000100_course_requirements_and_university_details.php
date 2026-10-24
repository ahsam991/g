<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Documents a course asks for. Drives the checklist on each application.
        Schema::create('course_document_types', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('document_type_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['course_id', 'document_type_id']);
            $table->index('document_type_id');
        });

        Schema::create('university_contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('university_id')->constrained()->cascadeOnDelete();
            $table->string('name', 120);
            $table->string('role', 120)->nullable();
            $table->string('email', 190)->nullable();
            $table->string('phone', 40)->nullable();
            $table->timestamps();

            $table->index('university_id');
        });

        Schema::create('university_campuses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('university_id')->constrained()->cascadeOnDelete();
            $table->string('name', 150);
            $table->string('city', 120)->nullable();
            $table->string('address', 255)->nullable();
            $table->timestamps();

            $table->index('university_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('university_campuses');
        Schema::dropIfExists('university_contacts');
        Schema::dropIfExists('course_document_types');
    }
};
