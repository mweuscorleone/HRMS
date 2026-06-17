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
        Schema::create('job_positions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('derpartment_id')->constrained('departments', 'department_id')->cascadeOnDelete();
            $table->string('title');
            $table->string('vacancies');
            $table->date('closing_date');
            $table->enum('status', ['draft', 'open', 'interviewing', 'closed', 'filled', 'cancelled', 'on_hold'])->default('draft');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_positions');
    }
};
