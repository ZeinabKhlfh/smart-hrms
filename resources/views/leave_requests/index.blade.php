<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Leave Requests - Smart HRMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        body {
            background-color: #f5f6fa;
            font-family: Arial, sans-serif;
        }

        .main-content {
            margin-left: 250px;
            padding: 35px;
        }

        .content-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        .page-title {
            font-weight: 700;
            color: #343a40;
        }

        .table th {
            white-space: nowrap;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-approved {
            background: #d1e7dd;
            color: #0f5132;
        }

        .status-rejected {
            background: #f8d7da;
            color: #842029;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<div class="main-content">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h2 class="page-title">Leave Requests</h2>
            <p class="text-muted">Manage and monitor employee leave requests.</p>
        </div>

        <div class="d-flex gap-2">
            <a href="/dashboard" class="btn-back">
                <i class="bi bi-arrow-left"></i> Go Back
            </a>

            <!-- Add Button: Administrator, HR Officer and Employee -->
            @if(in_array(Auth::user()->role, ['Administrator', 'HR Officer', 'Employee']))
                <a href="/leave-requests/create" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Add Leave Request
                </a>
            @endif
        </div>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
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

    <!-- Leave Requests Table -->
    <div class="content-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Employee</th>
                        <th>Leave Type</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($leaveRequests as $leaveRequest)
                        <tr>
                            <td>{{ $leaveRequest->id }}</td>

                            <td>
                                @if($leaveRequest->employee)
                                    {{ $leaveRequest->employee->first_name }}
                                    {{ $leaveRequest->employee->last_name }}
                                @else
                                    Unknown Employee
                                @endif
                            </td>

                            <td>{{ $leaveRequest->leave_type }}</td>
                            <td>{{ $leaveRequest->start_date }}</td>
                            <td>{{ $leaveRequest->end_date }}</td>
                            <td>{{ $leaveRequest->reason ?? '—' }}</td>

                            <!-- Status -->
                            <td>
                                @if($leaveRequest->status === 'Pending')
                                    <span class="status-badge status-pending">Pending</span>
                                @elseif($leaveRequest->status === 'Approved')
                                    <span class="status-badge status-approved">Approved</span>
                                @else
                                    <span class="status-badge status-rejected">Rejected</span>
                                @endif
                            </td>

                            <!-- Actions -->
                            <td>
                                <div class="action-buttons">

                                    <!-- Edit: Administrator and HR Officer only -->
                                    @if(in_array(Auth::user()->role, ['Administrator', 'HR Officer']))
                                        <a href="/leave-requests/{{ $leaveRequest->id }}/edit"
                                           class="btn btn-primary btn-sm">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                    @endif

                                    <!-- Approve and Reject: Administrator, HR Officer and Manager -->
                                    @if(in_array(Auth::user()->role, ['Administrator', 'HR Officer', 'Manager']) && $leaveRequest->status === 'Pending')

                                        <form action="/leave-requests/{{ $leaveRequest->id }}/approve"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to approve this leave request?');">
                                            @csrf
                                            @method('PUT')

                                            <button type="submit" class="btn btn-success btn-sm">
                                                <i class="bi bi-check-circle"></i> Approve
                                            </button>
                                        </form>

                                        <form action="/leave-requests/{{ $leaveRequest->id }}/reject"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to reject this leave request?');">
                                            @csrf
                                            @method('PUT')

                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="bi bi-x-circle"></i> Reject
                                            </button>
                                        </form>

                                    @endif

                                    <!-- Delete: Administrator and HR Officer only -->
                                    @if(in_array(Auth::user()->role, ['Administrator', 'HR Officer']))
                                        <form action="/leave-requests/{{ $leaveRequest->id }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to permanently delete this leave request? This action cannot be undone.');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-dark btn-sm">
                                                <i class="bi bi-trash"></i> Delete
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                No leave requests found.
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
