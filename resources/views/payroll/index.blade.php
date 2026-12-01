<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Payroll Management - Smart HRMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        body {
            background-color: #f5f6fa;
            font-family: Arial, sans-serif;
            color: #343a40;
        }

        .main-content {
            margin-left: 250px;
            padding: 35px;
        }

        .page-title {
            font-weight: 700;
            margin-bottom: 6px;
        }

        .content-card,
        .stat-card {
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        .content-card {
            padding: 25px;
        }

        .stat-card {
            padding: 22px;
            height: 100%;
            border-left: 4px solid #0d6efd;
        }

        .stat-card.paid-card {
            border-left-color: #198754;
        }

        .stat-card.pending-card {
            border-left-color: #ffc107;
        }

        .stat-label {
            color: #6c757d;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .stat-value {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 0;
        }

        .stat-icon {
            font-size: 25px;
            color: #0d6efd;
        }

        .paid-card .stat-icon {
            color: #198754;
        }

        .pending-card .stat-icon {
            color: #d39e00;
        }

        .table th {
            white-space: nowrap;
            font-size: 13px;
            padding: 15px 12px;
        }

        .table td {
            white-space: nowrap;
            padding: 14px 12px;
            font-size: 14px;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-paid {
            background: #d1e7dd;
            color: #0f5132;
        }

        .employee-name {
            font-weight: 600;
        }

        .salary-value {
            font-weight: 700;
            color: #198754;
        }

        .action-buttons {
            display: flex;
            gap: 7px;
        }

        .btn-back {
            display: inline-block;
            padding: 9px 15px;
            background: #e9ecef;
            color: #343a40;
            text-decoration: none;
            border-radius: 7px;
        }

        .btn-back:hover {
            background: #dee2e6;
            color: #212529;
        }

        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
                padding: 15px;
            }

            .content-card {
                padding: 15px;
            }

            .page-header {
                align-items: flex-start !important;
            }
        }
    </style>
</head>

<body>

<div class="main-content">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3 page-header">

        <div>
            <h2 class="page-title">Payroll Management</h2>
            <p class="text-muted mb-0">
                Manage employee salaries and payment records.
            </p>
        </div>

        <div class="d-flex gap-2">

            <a href="/dashboard" class="btn-back">
                <i class="bi bi-arrow-left"></i> Go Back
            </a>

            @if(in_array(auth()->user()->role, ['Administrator', 'HR Officer']))
                <a href="/payroll/create" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Add Payroll
                </a>
            @endif

        </div>
    </div>


    <!-- Summary Cards -->
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="stat-label">Total Payroll Records</p>
                        <h3 class="stat-value">{{ $payrolls->count() }}</h3>
                    </div>
                    <i class="bi bi-wallet2 stat-icon"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card paid-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="stat-label">Paid Records</p>
                        <h3 class="stat-value">
                            {{ $payrolls->where('payment_status', 'Paid')->count() }}
                        </h3>
                    </div>
                    <i class="bi bi-check-circle stat-icon"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card pending-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="stat-label">Pending Records</p>
                        <h3 class="stat-value">
                            {{ $payrolls->where('payment_status', 'Pending')->count() }}
                        </h3>
                    </div>
                    <i class="bi bi-clock-history stat-icon"></i>
                </div>
            </div>
        </div>

    </div>


    <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif


    <!-- Error Message -->
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif


    <!-- Payroll Table -->
    <div class="content-card">

        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <h5 class="fw-bold mb-0">Payroll Records</h5>

            <span class="text-muted small">
                {{ $payrolls->count() }} record(s)
            </span>
        </div>

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Employee</th>
                        <th>Payroll Month</th>
                        <th>Basic Salary</th>
                        <th>Allowances</th>
                        <th>Bonus</th>
                        <th>Deductions</th>
                        <th>Net Salary</th>
                        <th>Payment Date</th>
                        <th>Status</th>

                        @if(in_array(auth()->user()->role, ['Administrator', 'HR Officer']))
                            <th>Actions</th>
                        @endif
                    </tr>
                </thead>

                <tbody>

                    @forelse($payrolls as $payroll)

                        <tr>
                            <td>{{ $payroll->id }}</td>

                            <td class="employee-name">
                                @if($payroll->employee)
                                    {{ $payroll->employee->first_name }}
                                    {{ $payroll->employee->last_name }}
                                @else
                                    Unknown Employee
                                @endif
                            </td>

                            <td>{{ $payroll->payroll_month }}</td>

                            <td>{{ number_format($payroll->basic_salary, 2) }}</td>

                            <td>{{ number_format($payroll->allowances, 2) }}</td>

                            <td>{{ number_format($payroll->bonus, 2) }}</td>

                            <td>{{ number_format($payroll->deductions, 2) }}</td>

                            <td class="salary-value">
                                {{ number_format($payroll->net_salary, 2) }}
                            </td>

                            <td>{{ $payroll->payment_date ?? '—' }}</td>

                            <td>
                                @if($payroll->payment_status === 'Paid')
                                    <span class="status-badge status-paid">
                                        <i class="bi bi-check-circle"></i> Paid
                                    </span>
                                @else
                                    <span class="status-badge status-pending">
                                        <i class="bi bi-clock"></i> Pending
                                    </span>
                                @endif
                            </td>

                            @if(in_array(auth()->user()->role, ['Administrator', 'HR Officer']))
                                <td>
                                    <div class="action-buttons">

                                        <a href="/payroll/{{ $payroll->id }}/edit"
                                           class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form action="/payroll/{{ $payroll->id }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this payroll record?');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>

                                        </form>

                                    </div>
                                </td>
                            @endif

                        </tr>

                    @empty

                        <tr>
                            <td colspan="{{ in_array(auth()->user()->role, ['Administrator', 'HR Officer']) ? 11 : 10 }}"
                                class="text-center text-muted py-5">

                                <i class="bi bi-folder2-open fs-2 d-block mb-2"></i>

                                No payroll records found.

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
