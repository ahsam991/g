<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('study_levels', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 100)->unique();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('slug', 150)->unique();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('intakes', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50);
            $table->unsignedTinyInteger('month');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('course_intakes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('intake_id')->constrained()->cascadeOnDelete();
            $table->date('application_deadline')->nullable();
            $table->timestamps();

            $table->unique(['course_id', 'intake_id']);
            $table->index('application_deadline');
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->string('level', 50)->nullable()->change();
            $table->foreignId('study_level_id')->nullable()->after('university_id')->constrained()->nullOnDelete();
            $table->foreignId('subject_id')->nullable()->after('study_level_id')->constrained()->nullOnDelete();
            $table->char('currency', 3)->default('GBP')->after('tuition_fee');
            $table->decimal('tuition_fee_gbp', 10, 2)->nullable()->after('currency');
            $table->decimal('ielts_min', 3, 1)->nullable();
            $table->decimal('gpa_min', 3, 2)->nullable();
            $table->unsignedSmallInteger('duration_months')->nullable();
        });

        Schema::create('scholarships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('university_id')->constrained()->cascadeOnDelete();
            $table->string('name', 200);
            $table->string('amount', 100)->nullable();
            $table->text('description')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();

            $table->index('university_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scholarships');

        Schema::table('courses', function (Blueprint $table) {
            $table->dropConstrainedForeignId('study_level_id');
            $table->dropConstrainedForeignId('subject_id');
            $table->dropColumn(['currency', 'tuition_fee_gbp', 'ielts_min', 'gpa_min', 'duration_months']);
        });

        Schema::dropIfExists('course_intakes');
        Schema::dropIfExists('intakes');
        Schema::dropIfExists('subjects');
        Schema::dropIfExists('study_levels');
    }
};
