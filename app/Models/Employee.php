<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Department;
use App\Models\Attendance;
use App\Models\LeaveRequest;

class Employee extends Model
{
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'gender',
        'date_of_birth',
        'address',
        'job_title',
        'hire_date',
        'employment_status',
        'department_id',
    ];

    // An employee belongs to one department
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    // An employee can have many attendance records
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    // An employee can have many leave requests
    public function leaveRequests()
    {
        return $this->hasMany(LeaveRequest::class);
    }
}
