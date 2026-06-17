<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('interviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('applicant_id')->constrained('applicants')->cascadeOnDelete();
            $table->foreignId('interviewer_id')->constrained('employees', 'employee_id')->cascadeOnDelete();
            $table->dateTime('interview_date');
            $table->integer('score');
            $table->string('remarks')->nullable();
            $table->enum('status', ['scheduled', 'in_progress', 'completed', 'passed', 'failed', 'cancelled', 'rescheduled'])->default('scheduled');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interviews');
    }
};
