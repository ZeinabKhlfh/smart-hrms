
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Attendance - Smart HRMS</title>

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

    <div class="mb-4">
        <h2 class="page-title">Add Attendance</h2>
        <p class="text-muted">Record an employee's daily attendance.</p>

        <a href="/dashboard" class="btn-back">
            <i class="bi bi-arrow-left"></i> Go Back
        </a>
    </div>

    <div class="form-card">

        <form action="/attendances" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Employee</label>

                <select name="employee_id" class="form-select" required>
                    <option value="">Select Employee</option>

                    @foreach($employees as $employee)
                        <option value="{{ $employee->id }}"
                            {{ old('employee_id') == $employee->id ? 'selected' : '' }}>
                            {{ $employee->first_name }} {{ $employee->last_name }}
                        </option>
                    @endforeach
                </select>

                @error('employee_id')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Attendance Date</label>

                <input type="date"
                       name="attendance_date"
                       class="form-control"
                       value="{{ old('attendance_date', date('Y-m-d')) }}"
                       required>

                @error('attendance_date')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Check In</label>

                    <input type="time"
                           name="check_in"
                           class="form-control"
                           value="{{ old('check_in') }}">

                    @error('check_in')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Check Out</label>

                    <input type="time"
                           name="check_out"
                           class="form-control"
                           value="{{ old('check_out') }}">

                    @error('check_out')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Attendance Status</label>

                <select name="status" class="form-select" required>
                    <option value="Present" {{ old('status', 'Present') == 'Present' ? 'selected' : '' }}>Present</option>
                    <option value="Absent" {{ old('status') == 'Absent' ? 'selected' : '' }}>Absent</option>
                    <option value="Late" {{ old('status') == 'Late' ? 'selected' : '' }}>Late</option>
                    <option value="Half Day" {{ old('status') == 'Half Day' ? 'selected' : '' }}>Half Day</option>
                </select>

                @error('status')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Notes (Optional)</label>

                <textarea name="notes"
                          class="form-control"
                          rows="3"
                          placeholder="Enter additional information...">{{ old('notes') }}</textarea>

                @error('notes')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-circle"></i> Save Attendance
            </button>

            <a href="/attendances" class="btn btn-secondary">
                Cancel
            </a>

        </form>

    </div>

</div>

</body>
</html>
