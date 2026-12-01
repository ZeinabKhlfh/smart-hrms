<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;

class DepartmentController extends Controller
{
    // Display all departments
    public function index()
    {
        $departments = Department::all();

        return view('departments.index', compact('departments'));
    }

    // Display the department registration form
    public function create()
    {
        return view('departments.create');
    }
        // Save a new department
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:departments,name',
            'description' => 'nullable|string',
            'location' => 'nullable|string|max:255',
        ]);

        Department::create($validated);

        return redirect('/departments')
            ->with('success', 'Department added successfully!');
    }
        // Display the department edit form
    public function edit($id)
    {
        $department = Department::findOrFail($id);

        return view('departments.edit', compact('department'));
    }

    // Update department information
    public function update(Request $request, $id)
    {
        $department = Department::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:departments,name,' . $id,
            'description' => 'nullable|string',
            'location' => 'nullable|string|max:255',
        ]);

        $department->update($validated);

        return redirect('/departments')
            ->with('success', 'Department updated successfully!');
    }
        // Delete a department
    public function destroy($id)
    {
        $department = Department::findOrFail($id);

        $department->delete();

        return redirect('/departments')
            ->with('success', 'Department deleted successfully!');
    }
}