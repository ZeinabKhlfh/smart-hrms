<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart HRMS | Employees</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <!-- Navigation Bar -->
    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="/dashboard">Smart HRMS</a>
            <span class="text-white">Admin Dashboard</span>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">

            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar p-3">
                <h5 class="mb-4">Menu</h5>

                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a href="/dashboard" class="nav-link">Dashboard</a>
                    </li>

                    <li class="nav-item">
                        <a href="/employees" class="nav-link active">Employees</a>
                    </li>

                    <li class="nav-item">
                        <a href="/departments" class="nav-link">Departments</a>
                    </li>
                </ul>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 p-4">

                <!-- Page Heading -->
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                    <div>
                        <h2>Employee Management</h2>
                        <p class="text-muted">View and manage employee records.</p>
                    </div>

                    <div class="d-flex gap-2">

                        <!-- Go Back to Dashboard -->
                        <a href="/dashboard" class="btn-back">
                            <i class="bi bi-arrow-left"></i> Go Back
                        </a>

                        <!-- Add Employee Button -->
                        <a href="/employees/create" class="btn btn-primary">
                            + Add Employee
                        </a>

                    </div>
                </div>

                <!-- Success Message -->
                @if(session('success'))
                    <div class="alert alert-success mt-3">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Error Message -->
                @if(session('error'))
                    <div class="alert alert-danger mt-3">
                        {{ session('error') }}
                    </div>
                @endif

                <!-- Employee List Card -->
                <div class="card mt-4">

                    <div class="card-header">
                        <h5 class="mb-0">Employee List</h5>
                    </div>

                    <div class="card-body">

                        <div class="table-responsive">

                            <table class="table table-striped table-hover">

                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Employee Name</th>
                                        <th>Email</th>
                                        <th>Position</th>
                                        <th>Department</th>
                                        <th>Hire Date</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @forelse($employees as $employee)

                                        <tr>
                                            <td>{{ $employee->id }}</td>

                                            <td>
                                                {{ $employee->first_name }}
                                                {{ $employee->last_name }}
                                            </td>

                                            <td>{{ $employee->email }}</td>

                                            <td>{{ $employee->job_title }}</td>

                                            <td>
                                                {{ $employee->department->name ?? 'Not assigned' }}
                                            </td>

                                            <td>{{ $employee->hire_date }}</td>

                                            <td>{{ $employee->employment_status }}</td>

                                            <td>

                                                <!-- Edit Button -->
                                                <a href="/employees/{{ $employee->id }}/edit"
                                                   class="btn btn-sm btn-primary">
                                                    Edit
                                                </a>

                                                <!-- Delete Form -->
                                                <form action="/employees/{{ $employee->id }}"
                                                      method="POST"
                                                      class="d-inline"
                                                      onsubmit="return confirm('Are you sure you want to delete this employee?');">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        Delete
                                                    </button>

                                                </form>

                                            </td>
                                        </tr>

                                    @empty

                                        <tr>
                                            <td colspan="8" class="text-center text-muted">
                                                No employees found.
                                            </td>
                                        </tr>

                                    @endforelse

                                </tbody>

                            </table>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>
