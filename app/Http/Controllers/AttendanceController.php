<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    // Display attendance records.
    public function index()
    {
        $user = Auth::user();

        $query = Attendance::with('employee')
            ->latest('attendance_date');

        // Employees can only see their own attendance.
        if ($user->role === 'Employee') {
            $employee = Employee::where('email', $user->email)->first();

            if (!$employee) {
                $attendances = collect();
            } else {
                $attendances = $query
                    ->where('employee_id', $employee->id)
                    ->get();
            }

        // Managers can only see attendance from their department.
        } elseif ($user->role === 'Manager') {
            if (!$user->department_id) {
                $attendances = collect();
            } else {
                $attendances = $query
                    ->whereHas('employee', function ($employeeQuery) use ($user) {
                        $employeeQuery->where('department_id', $user->department_id);
                    })
                    ->get();
            }

        // Administrators and HR Officers can see all attendance.
        } else {
            $attendances = $query->get();
        }

        return view('attendances.index', compact('attendances'));
    }

    // Show the form to create attendance.
    public function create()
    {
        $employees = Employee::all();

        return view('attendances.create', compact('employees'));
    }

    // Store a new attendance record.
    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'attendance_date' => 'required|date',
            'check_in' => 'nullable|date_format:H:i',
            'check_out' => 'nullable|date_format:H:i|after:check_in',
            'status' => 'required|in:Present,Absent,Late,Half Day',
            'notes' => 'nullable|string',
        ]);

        Attendance::create($validated);

        return redirect('/attendances')
            ->with('success', 'Attendance recorded successfully!');
    }

    // Show the form to edit attendance.
    public function edit($id)
    {
        $attendance = Attendance::findOrFail($id);
        $employees = Employee::all();

        return view('attendances.edit', compact('attendance', 'employees'));
    }

    // Update an existing attendance record.
    public function update(Request $request, $id)
    {
        $attendance = Attendance::findOrFail($id);

        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'attendance_date' => 'required|date',
            'check_in' => 'nullable|date_format:H:i',
            'check_out' => 'nullable|date_format:H:i|after:check_in',
            'status' => 'required|in:Present,Absent,Late,Half Day',
            'notes' => 'nullable|string',
        ]);

        $attendance->update($validated);

        return redirect('/attendances')
            ->with('success', 'Attendance updated successfully!');
    }

    // Delete an attendance record.
    public function destroy($id)
    {
        $attendance = Attendance::findOrFail($id);

        $attendance->delete();

        return redirect('/attendances')
            ->with('success', 'Attendance deleted successfully!');
    }

    // Employee checks in.
    public function checkIn()
    {
        $employee = Employee::where('email', Auth::user()->email)->first();

        if (!$employee) {
            return back()->with('error', 'Employee profile not found.');
        }

        $today = now()->toDateString();

        $attendance = Attendance::firstOrCreate(
            [
                'employee_id' => $employee->id,
                'attendance_date' => $today,
            ],
            [
                'check_in' => now()->format('H:i:s'),
                'status' => 'Present',
            ]
        );

        if (!$attendance->wasRecentlyCreated) {
            if ($attendance->check_in) {
                return back()->with('error', 'You have already checked in today.');
            }

            $attendance->update([
                'check_in' => now()->format('H:i:s'),
                'status' => 'Present',
            ]);
        }

        return back()->with('success', 'You have checked in successfully!');
    }

    // Employee checks out.
    public function checkOut()
    {
        $employee = Employee::where('email', Auth::user()->email)->first();

        if (!$employee) {
            return back()->with('error', 'Employee profile not found.');
        }

        $today = now()->toDateString();

        $attendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('attendance_date', $today)
            ->first();

        if (!$attendance || !$attendance->check_in) {
            return back()->with('error', 'You must check in before checking out.');
        }

        if ($attendance->check_out) {
            return back()->with('error', 'You have already checked out today.');
        }

        $attendance->update([
            'check_out' => now()->format('H:i:s'),
        ]);

        return back()->with('success', 'You have checked out successfully!');
    }
}
