<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Leave Request - Smart HRMS</title>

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

        .form-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
            max-width: 850px;
        }

        .page-title {
            font-weight: 700;
            color: #343a40;
        }

        .form-label {
            font-weight: 600;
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
    <div class="mb-4">
        <h2 class="page-title">Edit Leave Request</h2>
        <p class="text-muted">Correct or update employee leave request information.</p>

        <a href="/dashboard" class="btn-back">
            <i class="bi bi-arrow-left"></i> Go Back
        </a>
    </div>

    <!-- Edit Form -->
    <div class="form-card">

        <form action="/leave-requests/{{ $leaveRequest->id }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Employee -->
            <div class="mb-3">
                <label class="form-label">Employee</label>

                <select name="employee_id" class="form-select" required>
                    <option value="">Select Employee</option>

                    @foreach($employees as $employee)
                        <option value="{{ $employee->id }}"
                            {{ old('employee_id', $leaveRequest->employee_id) == $employee->id ? 'selected' : '' }}>
                            {{ $employee->first_name }} {{ $employee->last_name }}
                        </option>
                    @endforeach
                </select>

                @error('employee_id')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <!-- Leave Type -->
            <div class="mb-3">
                <label class="form-label">Leave Type</label>

                <select name="leave_type" class="form-select" required>
                    <option value="">Select Leave Type</option>

                    <option value="Annual" {{ old('leave_type', $leaveRequest->leave_type) == 'Annual' ? 'selected' : '' }}>Annual Leave</option>
                    <option value="Sick" {{ old('leave_type', $leaveRequest->leave_type) == 'Sick' ? 'selected' : '' }}>Sick Leave</option>
                    <option value="Emergency" {{ old('leave_type', $leaveRequest->leave_type) == 'Emergency' ? 'selected' : '' }}>Emergency Leave</option>
                    <option value="Unpaid" {{ old('leave_type', $leaveRequest->leave_type) == 'Unpaid' ? 'selected' : '' }}>Unpaid Leave</option>
                    <option value="Other" {{ old('leave_type', $leaveRequest->leave_type) == 'Other' ? 'selected' : '' }}>Other</option>
                </select>

                @error('leave_type')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <!-- Dates -->
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Start Date</label>

                    <input type="date"
                           name="start_date"
                           class="form-control"
                           value="{{ old('start_date', $leaveRequest->start_date) }}"
                           required>

                    @error('start_date')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">End Date</label>

                    <input type="date"
                           name="end_date"
                           class="form-control"
                           value="{{ old('end_date', $leaveRequest->end_date) }}"
                           required>

                    @error('end_date')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Reason -->
            <div class="mb-3">
                <label class="form-label">Reason (Optional)</label>

                <textarea name="reason"
                          class="form-control"
                          rows="4"
                          placeholder="Enter the reason for leave...">{{ old('reason', $leaveRequest->reason) }}</textarea>

                @error('reason')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <!-- Status -->
            <div class="mb-4">
                <label class="form-label">Request Status</label>

                <select name="status" class="form-select" required>
                    <option value="Pending" {{ old('status', $leaveRequest->status) == 'Pending' ? 'selected' : '' }}>Pending</option>
                    <option value="Approved" {{ old('status', $leaveRequest->status) == 'Approved' ? 'selected' : '' }}>Approved</option>
                    <option value="Rejected" {{ old('status', $leaveRequest->status) == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                </select>

                @error('status')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <!-- Buttons -->
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Save Changes
            </button>

            <a href="/leave-requests" class="btn btn-secondary">
                Cancel
            </a>

        </form>

    </div>

</div>

</body>
</html>
