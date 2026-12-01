<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobVacancy extends Model
{
    protected $fillable = [
        'job_title',
        'department_id',
        'description',
        'requirements',
        'location',
        'employment_type',
        'vacancies',
        'deadline',
        'status',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}
