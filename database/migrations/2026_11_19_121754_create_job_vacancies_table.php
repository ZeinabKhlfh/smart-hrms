<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_vacancies', function (Blueprint $table) {
            $table->id();

            // Job information
            $table->string('job_title');

            // Link vacancy to a department
            $table->foreignId('department_id')
                  ->nullable()
                  ->constrained()
                  ->nullOnDelete();

            $table->text('description')->nullable();
            $table->text('requirements')->nullable();
            $table->string('location')->nullable();

            // Employment information
            $table->enum('employment_type', [
                'Full-time',
                'Part-time',
                'Contract',
                'Internship'
            ])->default('Full-time');

            $table->unsignedInteger('vacancies')->default(1);
            $table->date('deadline')->nullable();

            // Vacancy status
            $table->enum('status', [
                'Open',
                'Closed',
                'On Hold'
            ])->default('Open');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_vacancies');
    }
};
