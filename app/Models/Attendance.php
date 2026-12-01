<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = [
        'employee_id',
        'attendance_date',
        'check_in',
        'check_out',
        'status',
        'notes',
    ];

    // Each attendance record belongs to one employee
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
