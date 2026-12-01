<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Smart HRMS</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <!-- Main Navigation -->
    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="/dashboard">
                Smart HRMS
            </a>

            <div class="d-flex align-items-center gap-3">

                @auth
                    <span class="text-white">
                        Welcome, {{ Auth::user()->name }}
                    </span>

                    <form action="/logout" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm">
                            Logout
                        </button>
                    </form>
                @endauth

                @guest
                    <a href="/login" class="btn btn-primary btn-sm">
                        Login
                    </a>
                @endguest

            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">

            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar p-3">
                <h5 class="mb-4">Menu</h5>

                <ul class="nav flex-column">

                    <!-- Dashboard: All Roles -->
                    <li class="nav-item">
                        <a href="/dashboard" class="nav-link active">Dashboard</a>
                    </li>

                    <!-- Employees: Administrator, HR Officer, Manager -->
                    @if(in_array(Auth::user()->role, ['Administrator', 'HR Officer', 'Manager']))
                        <li class="nav-item">
                            <a href="/employees" class="nav-link">Employees</a>
                        </li>
                    @endif

                    <!-- Departments: All Roles -->
                    <li class="nav-item">
                        <a href="/departments" class="nav-link">Departments</a>
                    </li>

                    <!-- Attendance: All Roles -->
                    <li class="nav-item">
                        <a href="/attendances" class="nav-link">Attendance</a>
                    </li>

                    <!-- Leave Requests: All Roles -->
                    <li class="nav-item">
                        <a href="/leave-requests" class="nav-link">Leave Requests</a>
                    </li>

                    <!-- Payroll: Administrator, HR Officer, Employee -->
                    @if(in_array(Auth::user()->role, ['Administrator', 'HR Officer', 'Employee']))
                        <li class="nav-item">
                            <a href="/payroll" class="nav-link">Payroll</a>
                        </li>
                    @endif

                    <!-- Recruitment: Administrator, HR Officer, Employee -->
                    @if(in_array(Auth::user()->role, ['Administrator', 'HR Officer', 'Employee']))
                        <li class="nav-item">
                            <a href="/job-vacancies" class="nav-link">Recruitment</a>
                        </li>
                    @endif

                    <!-- Performance: Administrator, HR Officer, Manager, Employee -->
                    @if(in_array(Auth::user()->role, ['Administrator', 'HR Officer', 'Manager', 'Employee']))
                        <li class="nav-item">
                            <a href="/performance-reviews" class="nav-link">Performance</a>
                        </li>
                    @endif

                    <!-- User Management: Administrator Only -->
                    @if(Auth::user()->role === 'Administrator')
                        <li class="nav-item">
                            <a href="/users" class="nav-link">User Management</a>
                        </li>
                    @endif

                </ul>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 p-4">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2>Dashboard</h2>
                        <p class="text-muted">
                            Welcome to Smart Human Resource Management System.
                        </p>
                    </div>

                    <button class="btn btn-primary" id="welcomeBtn">
                        Welcome
                    </button>
                </div>

                <!-- Statistics Cards -->
                <div class="row">

                    <!-- Total Active Employees -->
                    <div class="col-md-6 col-xl-3 mb-3">
                        <div class="card dashboard-card">
                            <div class="card-body">
                                <h6 class="text-muted">Total Employees</h6>
                                <h2>{{ $totalEmployees }}</h2>
                                <p>Active employees</p>
                            </div>
                        </div>
                    </div>

                    <!-- Present Today -->
                    <div class="col-md-6 col-xl-3 mb-3">
                        <div class="card dashboard-card">
                            <div class="card-body">
                                <h6 class="text-muted">Present Today</h6>
                                <h2>{{ $presentToday }}</h2>
                                <p>Employees marked present today</p>
                            </div>
                        </div>
                    </div>

                    <!-- Pending Leave Requests -->
                    <div class="col-md-6 col-xl-3 mb-3">
                        <div class="card dashboard-card">
                            <div class="card-body">
                                <h6 class="text-muted">Leave Requests</h6>
                                <h2>{{ $pendingLeaves }}</h2>
                                <p>Pending requests</p>
                            </div>
                        </div>
                    </div>

                    <!-- Total Departments -->
                    <div class="col-md-6 col-xl-3 mb-3">
                        <div class="card dashboard-card">
                            <div class="card-body">
                                <h6 class="text-muted">Departments</h6>
                                <h2>{{ $totalDepartments }}</h2>
                                <p>Total departments</p>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>

</body>
</html>
