<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerformanceReview extends Model
{
    protected $fillable = [
        'employee_id',
        'review_period',
        'review_date',
        'rating',
        'strengths',
        'areas_for_improvement',
        'comments',
        'reviewer_name',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
