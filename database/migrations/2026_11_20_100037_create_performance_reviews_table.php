<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('performance_reviews', function (Blueprint $table) {
            $table->id();

            // Employee being evaluated
            $table->foreignId('employee_id')
                  ->constrained()
                  ->cascadeOnDelete();

            // Review information
            $table->string('review_period');
            $table->date('review_date');

            // Performance rating from 1 to 5
            $table->unsignedTinyInteger('rating');

            // Feedback
            $table->text('strengths')->nullable();
            $table->text('areas_for_improvement')->nullable();
            $table->text('comments')->nullable();

            // Person conducting the review
            $table->string('reviewer_name');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('performance_reviews');
    }
};
