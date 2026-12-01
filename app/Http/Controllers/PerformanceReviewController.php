<?php

namespace App\Http\Controllers;

use App\Models\PerformanceReview;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PerformanceReviewController extends Controller
{
    // Display performance reviews according to the user's role
    public function index()
    {
        $user = Auth::user();

        $query = PerformanceReview::with('employee')->latest();

        if ($user->role === 'Employee') {

            $employee = Employee::where('email', $user->email)->first();

            $performanceReviews = $employee
                ? $query->where('employee_id', $employee->id)->get()
                : collect();

        } elseif ($user->role === 'Manager') {

            $performanceReviews = $user->department_id
                ? $query->whereHas('employee', function ($employeeQuery) use ($user) {
                    $employeeQuery->where('department_id', $user->department_id);
                })->get()
                : collect();

        } else {

            $performanceReviews = $query->get();
        }

        return view('performance_reviews.index', compact('performanceReviews'));
    }

    // Display the Add Performance Review form
    public function create()
    {
        $user = Auth::user();

        if ($user->role === 'Manager') {
            $employees = $user->department_id
                ? Employee::where('department_id', $user->department_id)->get()
                : collect();
        } else {
            $employees = Employee::all();
        }

        return view('performance_reviews.create', compact('employees'));
    }

    // Save a new performance review
    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'review_period' => 'required|string|max:255',
            'review_date' => 'required|date',
            'rating' => 'required|integer|min:1|max:5',
            'strengths' => 'nullable|string',
            'areas_for_improvement' => 'nullable|string',
            'comments' => 'nullable|string',
        ]);

        // Managers can only review employees in their own department
        if ($user->role === 'Manager') {
            $employee = Employee::findOrFail($validated['employee_id']);

            if (
                !$user->department_id ||
                $employee->department_id != $user->department_id
            ) {
                abort(403, 'You can only review employees in your department.');
            }
        }

        // Automatically assign the logged-in user's name as reviewer
        $validated['reviewer_name'] = $user->name;

        PerformanceReview::create($validated);

        return redirect('/performance-reviews')
            ->with('success', 'Performance review added successfully!');
    }

    // Display the Edit Performance Review form
    public function edit($id)
    {
        $performanceReview = PerformanceReview::findOrFail($id);
        $employees = Employee::all();

        return view('performance_reviews.edit', compact(
            'performanceReview',
            'employees'
        ));
    }

    // Update an existing performance review
    public function update(Request $request, $id)
    {
        $performanceReview = PerformanceReview::findOrFail($id);

        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'review_period' => 'required|string|max:255',
            'review_date' => 'required|date',
            'rating' => 'required|integer|min:1|max:5',
            'strengths' => 'nullable|string',
            'areas_for_improvement' => 'nullable|string',
            'comments' => 'nullable|string',
            'reviewer_name' => 'required|string|max:255',
        ]);

        $performanceReview->update($validated);

        return redirect('/performance-reviews')
            ->with('success', 'Performance review updated successfully!');
    }

    // Delete an existing performance review
    public function destroy($id)
    {
        $performanceReview = PerformanceReview::findOrFail($id);

        $performanceReview->delete();

        return redirect('/performance-reviews')
            ->with('success', 'Performance review deleted successfully!');
    }
}
