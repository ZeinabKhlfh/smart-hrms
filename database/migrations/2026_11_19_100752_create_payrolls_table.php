<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payrolls', function (Blueprint $table) {
            $table->id();

            // Link payroll to an employee
            $table->foreignId('employee_id')
                  ->constrained()
                  ->cascadeOnDelete();

            // Payroll period
            $table->string('payroll_month');

            // Salary details
            $table->decimal('basic_salary', 12, 2);
            $table->decimal('allowances', 12, 2)->default(0);
            $table->decimal('bonus', 12, 2)->default(0);
            $table->decimal('deductions', 12, 2)->default(0);
            $table->decimal('net_salary', 12, 2);

            // Payment details
            $table->date('payment_date')->nullable();

            $table->enum('payment_status', [
                'Pending',
                'Paid'
            ])->default('Pending');

            // Optional notes
            $table->text('notes')->nullable();

            $table->timestamps();

            // Prevent duplicate payroll for the same employee and month
            $table->unique(['employee_id', 'payroll_month']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payrolls');
    }
};
