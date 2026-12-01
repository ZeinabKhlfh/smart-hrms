<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\Payroll;
use App\Models\PerformanceReview;
use App\Models\Department;

class EmployeeController extends Controller
{
    // Display the employee creation form
    public function create()
    {
        $departments = Department::all();

        return view('employees.create', compact('departments'));
    }

    // Display all employees
    public function index()
    {
        $employees = Employee::with('department')->get();

        return view('employees.index', compact('employees'));
    }

    // Save a new employee
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email',
            'phone' => 'nullable|string|max:255',
            'gender' => 'nullable|string|max:255',
            'date_of_birth' => 'nullable|date',
            'address' => 'nullable|string|max:255',
            'job_title' => 'required|string|max:255',
            'hire_date' => 'required|date',
            'employment_status' => 'required|string|max:255',
            'department_id' => 'nullable|exists:departments,id',
        ]);

        Employee::create($validated);

        return redirect('/employees')
            ->with('success', 'Employee added successfully!');
    }

    // Display the employee editing form
    public function edit($id)
    {
        $employee = Employee::findOrFail($id);

        $departments = Department::all();

        return view('employees.edit', compact('employee', 'departments'));
    }

    // Update an employee
    public function update(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email,' . $id,
            'phone' => 'nullable|string|max:255',
            'gender' => 'nullable|string|max:255',
            'date_of_birth' => 'nullable|date',
            'address' => 'nullable|string|max:255',
            'job_title' => 'required|string|max:255',
            'hire_date' => 'required|date',
            'employment_status' => 'required|string|max:255',
            'department_id' => 'nullable|exists:departments,id',
        ]);

        $employee->update($validated);

        return redirect('/employees')
            ->with('success', 'Employee updated successfully!');
    }

    // Delete an employee only if no HR records are linked to them
    public function destroy($id)
    {
        $employee = Employee::findOrFail($id);

        $hasAttendance = Attendance::where('employee_id', $id)->exists();

        $hasLeaveRequests = LeaveRequest::where('employee_id', $id)->exists();

        $hasPayroll = Payroll::where('employee_id', $id)->exists();

        $hasPerformanceReviews = PerformanceReview::where('employee_id', $id)->exists();

        if (
            $hasAttendance ||
            $hasLeaveRequests ||
            $hasPayroll ||
            $hasPerformanceReviews
        ) {
            return redirect('/employees')
                ->with('error', 'This employee cannot be deleted because HR records are linked to their profile. Change their employment status to Inactive instead.');
        }

        $employee->delete();

        return redirect('/employees')
            ->with('success', 'Employee deleted successfully!');
    }
}
