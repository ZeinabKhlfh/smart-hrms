<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class AttendanceController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $query = Attendance::with('employee')
            ->latest('attendance_date');

        if ($user->role === 'Employee') {
            $employee = Employee::where('email', $user->email)->first();

            $attendances = $employee
                ? $query->where('employee_id', $employee->id)->get()
                : collect();
        } else {
            $attendances = $query->get();
        }

        return view('attendances.index', compact('attendances'));
    }

    public function create()
    {
        $employees = Employee::all();

        return view('attendances.create', compact('employees'));
    }

    // HR records attendance manually.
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

    // Employee checks in.
    public function checkIn()
    {
        $user = Auth::user();

        $employee = Employee::where('email', $user->email)->first();

        if (!$employee) {
            return back()->with('error', 'No employee profile is linked to your account.');
        }

        $today = Carbon::today();
        $now = Carbon::now();

        $existingAttendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('attendance_date', $today)
            ->first();

        if ($existingAttendance) {
            return back()->with('error', 'You have already checked in today.');
        }

        $status = $now->format('H:i') > '09:00' ? 'Late' : 'Present';

        Attendance::create([
            'employee_id' => $employee->id,
            'attendance_date' => $today->toDateString(),
            'check_in' => $now->format('H:i:s'),
            'status' => $status,
        ]);

        return back()->with('success', 'You checked in successfully!');
    }

    // Employee checks out.
    public function checkOut()
    {
        $user = Auth::user();

        $employee = Employee::where('email', $user->email)->first();

        if (!$employee) {
            return back()->with('error', 'No employee profile is linked to your account.');
        }

        $attendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('attendance_date', Carbon::today())
            ->first();

        if (!$attendance) {
            return back()->with('error', 'You must check in before checking out.');
        }

        if ($attendance->check_out) {
            return back()->with('error', 'You have already checked out today.');
        }

        $attendance->update([
            'check_out' => Carbon::now()->format('H:i:s'),
        ]);

        return back()->with('success', 'You checked out successfully!');
    }
}
