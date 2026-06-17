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
        Schema::create('payrolls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees', 'employee_id')->cascadeOnDelete();
            $table->foreignId('period_id')->constrained('payroll_periods')->cascadeOnDelete();
            $table->decimal('basic_salary', 15, 2);
            $table->decimal('allowance', 12, 2);
            $table->decimal('bonus', 12, 2);
            $table->decimal('deduction', 12, 2);
            $table->decimal('tax', 12 ,2);
            $table->decimal('net_salary', 15, 2);
            $table->foreignId('generated_by')->constrained('users')->cascadeOnDelete();
            $table->enum('status', ['approved', 'pending', 'cancelled', 'paid'])->default('pending');

            

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payrolls');
    }
};
