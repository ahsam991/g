<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_guardians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_id')->constrained()->cascadeOnDelete();
            $table->string('full_name', 150);
            $table->string('relationship', 40);
            $table->string('phone', 30)->nullable();
            $table->string('email', 190)->nullable();
            $table->string('preferred_language', 40)->nullable();
            $table->boolean('is_payer')->default(false);
            $table->boolean('may_contact')->default(false);
            $table->timestamp('consent_at')->nullable();
            $table->timestamps();

            $table->index('candidate_id');
        });

        // Every call, WhatsApp chat, email or visit. Kept as a record: entries are not edited or deleted.
        Schema::create('contact_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_id')->constrained()->cascadeOnDelete();
            $table->string('channel', 20);
            $table->string('direction', 3);
            $table->string('summary', 1000);
            $table->foreignId('logged_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('occurred_at');
            $table->timestamps();

            $table->index(['candidate_id', 'occurred_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_logs');
        Schema::dropIfExists('student_guardians');
    }
};
