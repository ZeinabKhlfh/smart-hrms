<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\Department;

class DashboardController extends Controller
{
    public function index()
    {
        // Count active employees
        $totalEmployees = Employee::where('employment_status', 'Active')
            ->count();

        // Count employees marked Present today
        $presentToday = Attendance::whereDate('attendance_date', today())
            ->where('status', 'Present')
            ->count();

        // Count pending leave requests
        $pendingLeaves = LeaveRequest::where('status', 'Pending')
            ->count();

        // Count all departments
        $totalDepartments = Department::count();

        return view('dashboard', compact(
            'totalEmployees',
            'presentToday',
            'pendingLeaves',
            'totalDepartments'
        ));
    }
}
