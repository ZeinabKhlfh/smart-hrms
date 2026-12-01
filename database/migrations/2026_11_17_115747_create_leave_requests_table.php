<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leave_requests', function (Blueprint $table) {
            $table->id();

            // Employee requesting leave
            $table->foreignId('employee_id')
                  ->constrained()
                  ->cascadeOnDelete();

            // Leave information
            $table->enum('leave_type', [
                'Annual',
                'Sick',
                'Emergency',
                'Unpaid',
                'Other'
            ]);

            $table->date('start_date');
            $table->date('end_date');

            $table->text('reason')->nullable();

            // Request approval status
            $table->enum('status', [
                'Pending',
                'Approved',
                'Rejected'
            ])->default('Pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leave_requests');
    }
};
