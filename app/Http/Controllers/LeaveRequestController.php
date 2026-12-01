<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeaveRequestController extends Controller
{
    // Display leave requests according to the user's role
    public function index()
    {
        $user = Auth::user();

        $query = LeaveRequest::with('employee')->latest();

        if ($user->role === 'Employee') {
            $employee = Employee::where('email', $user->email)->first();

            $leaveRequests = $employee
                ? $query->where('employee_id', $employee->id)->get()
                : collect();

        } elseif ($user->role === 'Manager') {
            $leaveRequests = $user->department_id
                ? $query->whereHas('employee', function ($employeeQuery) use ($user) {
                    $employeeQuery->where('department_id', $user->department_id);
                })->get()
                : collect();

        } else {
            $leaveRequests = $query->get();
        }

        return view('leave_requests.index', compact('leaveRequests'));
    }

    // Display the Add Leave Request form
    public function create()
    {
        $user = Auth::user();

        $employees = in_array($user->role, ['Administrator', 'HR Officer'])
            ? Employee::all()
            : collect();

        return view('leave_requests.create', compact('employees'));
    }

    // Save a new leave request
    public function store(Request $request)
    {
        $user = Auth::user();

        $rules = [
            'leave_type' => 'required|in:Annual,Sick,Emergency,Unpaid,Other',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'nullable|string',
        ];

        if (in_array($user->role, ['Administrator', 'HR Officer'])) {
            $rules['employee_id'] = 'required|exists:employees,id';
        }

        $validated = $request->validate($rules);

        if ($user->role === 'Employee') {
            $employee = Employee::where('email', $user->email)->first();

            if (!$employee) {
                abort(403, 'Employee profile not found.');
            }

            $validated['employee_id'] = $employee->id;
        }

        $validated['status'] = 'Pending';

        LeaveRequest::create($validated);

        return redirect('/leave-requests')
            ->with('success', 'Leave request submitted successfully!');
    }

    // Display the Edit Leave Request form
    public function edit($id)
    {
        $leaveRequest = LeaveRequest::findOrFail($id);
        $employees = Employee::all();

        return view('leave_requests.edit', compact('leaveRequest', 'employees'));
    }

    // Update an existing leave request
    public function update(Request $request, $id)
    {
        $leaveRequest = LeaveRequest::findOrFail($id);

        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'leave_type' => 'required|in:Annual,Sick,Emergency,Unpaid,Other',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'nullable|string',
            'status' => 'required|in:Pending,Approved,Rejected',
        ]);

        $leaveRequest->update($validated);

        return redirect('/leave-requests')
            ->with('success', 'Leave request updated successfully!');
    }

    // Approve a leave request
    public function approve($id)
    {
        $leaveRequest = LeaveRequest::findOrFail($id);

        if (Auth::user()->role === 'Manager') {
            $departmentId = Auth::user()->department_id;

            if (
                !$departmentId ||
                $leaveRequest->employee->department_id != $departmentId
            ) {
                abort(403, 'You cannot approve requests outside your department.');
            }
        }

        if ($leaveRequest->status !== 'Pending') {
            return redirect('/leave-requests')
                ->with('error', 'This request has already been processed.');
        }

        $leaveRequest->update(['status' => 'Approved']);

        return redirect('/leave-requests')
            ->with('success', 'Leave request approved successfully!');
    }

    // Reject a leave request
    public function reject($id)
    {
        $leaveRequest = LeaveRequest::findOrFail($id);

        if (Auth::user()->role === 'Manager') {
            $departmentId = Auth::user()->department_id;

            if (
                !$departmentId ||
                $leaveRequest->employee->department_id != $departmentId
            ) {
                abort(403, 'You cannot reject requests outside your department.');
            }
        }

        if ($leaveRequest->status !== 'Pending') {
            return redirect('/leave-requests')
                ->with('error', 'This request has already been processed.');
        }

        $leaveRequest->update(['status' => 'Rejected']);

        return redirect('/leave-requests')
            ->with('success', 'Leave request rejected successfully!');
    }

    // Delete a leave request
    public function destroy($id)
    {
        $leaveRequest = LeaveRequest::findOrFail($id);

        $leaveRequest->delete();

        return redirect('/leave-requests')
            ->with('success', 'Leave request deleted successfully!');
    }
}
