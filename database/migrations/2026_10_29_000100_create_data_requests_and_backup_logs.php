<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // UK GDPR: a student's request to erase their data. An admin approves (anonymise) or rejects with a reason.
        Schema::create('data_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_id')->constrained()->cascadeOnDelete();
            $table->string('type', 20)->default('erasure');
            $table->string('status', 20)->default('pending');
            $table->text('reason')->nullable();
            $table->foreignId('requested_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('handled_at')->nullable();
            $table->string('response', 1000)->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });

        Schema::create('backup_logs', function (Blueprint $table) {
            $table->id();
            $table->string('file', 255);
            $table->unsignedBigInteger('size_bytes')->default(0);
            $table->unsignedInteger('tables')->default(0);
            $table->string('status', 20)->default('ok');
            $table->string('error', 500)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('backup_logs');
        Schema::dropIfExists('data_requests');
    }
};
