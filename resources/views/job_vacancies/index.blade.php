<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Vacancies | Smart HRMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>

<div class="main-content container-fluid p-4">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Recruitment Management</h2>
            <p class="text-muted mb-0">Manage job vacancies and recruitment opportunities.</p>
        </div>

        <!-- Add Button: Administrator and HR Officer only -->
        @auth
            @if(in_array(auth()->user()->role, ['Administrator', 'HR Officer']))
                <a href="/job-vacancies/create" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Add Job Vacancy
                </a>
            @endif
        @endauth
    </div>

    <!-- Go Back Button -->
    <div class="mb-4">
        <a href="/dashboard" class="btn-back">
            <i class="bi bi-arrow-left"></i> Go Back
        </a>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Summary Cards -->
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card shadow-sm border-0 p-3">
                <h6 class="text-muted">Total Vacancies</h6>
                <h3 class="fw-bold">{{ $jobVacancies->count() }}</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 p-3">
                <h6 class="text-muted">Open Vacancies</h6>
                <h3 class="fw-bold text-success">
                    {{ $jobVacancies->where('status', 'Open')->count() }}
                </h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 p-3">
                <h6 class="text-muted">Closed Vacancies</h6>
                <h3 class="fw-bold text-danger">
                    {{ $jobVacancies->where('status', 'Closed')->count() }}
                </h3>
            </div>
        </div>

    </div>

    <!-- Job Vacancies Table -->
    <div class="card shadow-sm border-0">
        <div class="card-body">

            <h5 class="fw-bold mb-3">All Job Vacancies</h5>

            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Job Title</th>
                            <th>Department</th>
                            <th>Employment Type</th>
                            <th>Location</th>
                            <th>Positions</th>
                            <th>Deadline</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($jobVacancies as $jobVacancy)

                            <tr>
                                <td>{{ $jobVacancy->id }}</td>

                                <td>{{ $jobVacancy->job_title }}</td>

                                <td>
                                    {{ $jobVacancy->department->name ?? 'Not Assigned' }}
                                </td>

                                <td>{{ $jobVacancy->employment_type }}</td>

                                <td>{{ $jobVacancy->location ?? 'Not Specified' }}</td>

                                <td>{{ $jobVacancy->vacancies }}</td>

                                <td>
                                    {{ $jobVacancy->deadline
                                        ? \Carbon\Carbon::parse($jobVacancy->deadline)->format('d M Y')
                                        : 'No Deadline' }}
                                </td>

                                <td>
                                    @if($jobVacancy->status == 'Open')
                                        <span class="badge bg-success">Open</span>
                                    @elseif($jobVacancy->status == 'Closed')
                                        <span class="badge bg-danger">Closed</span>
                                    @else
                                        <span class="badge bg-warning text-dark">On Hold</span>
                                    @endif
                                </td>

                                <!-- Actions: Administrator and HR Officer only -->
                                <td>
                                    @auth
                                        @if(in_array(auth()->user()->role, ['Administrator', 'HR Officer']))
                                            <div class="d-flex gap-2">

                                                <!-- Edit Button -->
                                                <a href="/job-vacancies/{{ $jobVacancy->id }}/edit"
                                                   class="btn btn-sm btn-warning">
                                                    <i class="bi bi-pencil-square"></i> Edit
                                                </a>

                                                <!-- Delete Button -->
                                                <form action="/job-vacancies/{{ $jobVacancy->id }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Are you sure you want to delete this job vacancy?');">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        <i class="bi bi-trash"></i> Delete
                                                    </button>

                                                </form>

                                            </div>
                                        @else
                                            <span class="text-muted">No actions available</span>
                                        @endif
                                    @endauth
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    <i class="bi bi-briefcase fs-2"></i>
                                    <p class="mb-0 mt-2">No job vacancies found.</p>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
