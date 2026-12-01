<?php

namespace App\Http\Controllers;

use App\Models\JobVacancy;
use App\Models\Department;
use Illuminate\Http\Request;

class JobVacancyController extends Controller
{
    // Display all job vacancies
    public function index()
    {
        $jobVacancies = JobVacancy::with('department')
            ->latest()
            ->get();

        return view('job_vacancies.index', compact('jobVacancies'));
    }

    // Display the Add Job Vacancy form
    public function create()
    {
        $departments = Department::all();

        return view('job_vacancies.create', compact('departments'));
    }

    // Save a new job vacancy
    public function store(Request $request)
    {
        $validated = $request->validate([
            'job_title' => 'required|string|max:255',
            'department_id' => 'nullable|exists:departments,id',
            'description' => 'nullable|string',
            'requirements' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            'employment_type' => 'required|in:Full-time,Part-time,Contract,Internship',
            'vacancies' => 'required|integer|min:1',
            'deadline' => 'nullable|date|after_or_equal:today',
            'status' => 'required|in:Open,Closed,On Hold',
        ]);

        JobVacancy::create($validated);

        return redirect('/job-vacancies')
            ->with('success', 'Job vacancy added successfully!');
    }

    // Display the Edit Job Vacancy form
    public function edit($id)
    {
        $jobVacancy = JobVacancy::findOrFail($id);
        $departments = Department::all();

        return view('job_vacancies.edit', compact('jobVacancy', 'departments'));
    }

    // Update an existing job vacancy
    public function update(Request $request, $id)
    {
        $jobVacancy = JobVacancy::findOrFail($id);

        $validated = $request->validate([
            'job_title' => 'required|string|max:255',
            'department_id' => 'nullable|exists:departments,id',
            'description' => 'nullable|string',
            'requirements' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            'employment_type' => 'required|in:Full-time,Part-time,Contract,Internship',
            'vacancies' => 'required|integer|min:1',
            'deadline' => 'nullable|date',
            'status' => 'required|in:Open,Closed,On Hold',
        ]);

        $jobVacancy->update($validated);

        return redirect('/job-vacancies')
            ->with('success', 'Job vacancy updated successfully!');
    }

    // Delete an existing job vacancy
    public function destroy($id)
    {
        $jobVacancy = JobVacancy::findOrFail($id);

        $jobVacancy->delete();

        return redirect('/job-vacancies')
            ->with('success', 'Job vacancy deleted successfully!');
    }
}
