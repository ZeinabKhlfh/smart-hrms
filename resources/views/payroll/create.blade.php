<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Payroll - Smart HRMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        .main-content {
            margin-left: 250px;
            padding: 30px;
        }

        .content-card {
            background: #fff;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        }

        .form-label {
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-control, .form-select {
            padding: 10px 12px;
            border-radius: 8px;
        }

        .net-salary-box {
            background: #eaf7ef;
            border: 1px solid #b7e4c7;
            border-radius: 10px;
            padding: 18px;
        }

        .btn-save {
            background: #198754;
            color: white;
            padding: 10px 22px;
            border-radius: 8px;
            border: none;
        }

        .btn-save:hover {
            background: #146c43;
            color: white;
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

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h2 class="fw-bold mb-1">Add Payroll</h2>
            <p class="text-muted mb-0">Create a new employee payroll record.</p>
        </div>

        <a href="/dashboard" class="btn-back">
            <i class="bi bi-arrow-left"></i> Go Back
        </a>
    </div>

    <div class="content-card">

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Please correct the following errors:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/payroll" method="POST">
            @csrf

            <h5 class="fw-bold mb-3">Employee Information</h5>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label">Employee <span class="text-danger">*</span></label>

                    <select name="employee_id" class="form-select" required>
                        <option value="">Select Employee</option>

                        @foreach ($employees as $employee)
                            <option value="{{ $employee->id }}"
                                {{ old('employee_id') == $employee->id ? 'selected' : '' }}>
                                {{ $employee->first_name }} {{ $employee->last_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Payroll Month <span class="text-danger">*</span></label>

                    <input
                        type="text"
                        name="payroll_month"
                        class="form-control"
                        placeholder="YYYY-MM (Example: 2026-11)"
                        value="{{ old('payroll_month') }}"
                        pattern="[0-9]{4}-(0[1-9]|1[0-2])"
                        title="Enter the month in YYYY-MM format, for example 2026-11."
                        required
                    >

                    <small class="text-muted">Enter the year and month, for example 2026-11.</small>
                </div>
            </div>

            <hr class="my-4">

            <h5 class="fw-bold mb-3">Salary Details</h5>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label">Basic Salary <span class="text-danger">*</span></label>
                    <input type="number" name="basic_salary" id="basic_salary"
                           class="form-control" min="0" step="0.01"
                           value="{{ old('basic_salary') }}" placeholder="Enter basic salary" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Allowances</label>
                    <input type="number" name="allowances" id="allowances"
                           class="form-control" min="0" step="0.01"
                           value="{{ old('allowances', 0) }}" placeholder="Enter allowances">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Bonus</label>
                    <input type="number" name="bonus" id="bonus"
                           class="form-control" min="0" step="0.01"
                           value="{{ old('bonus', 0) }}" placeholder="Enter bonus">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Deductions</label>
                    <input type="number" name="deductions" id="deductions"
                           class="form-control" min="0" step="0.01"
                           value="{{ old('deductions', 0) }}" placeholder="Enter deductions">
                </div>

                <div class="col-12">
                    <div class="net-salary-box">
                        <label class="form-label text-success">Estimated Net Salary</label>
                        <h3 class="fw-bold text-success mb-0">
                            <span id="net_salary">0.00</span>
                        </h3>
                        <small class="text-muted">
                            Basic Salary + Allowances + Bonus - Deductions
                        </small>
                    </div>
                </div>
            </div>

            <hr class="my-4">

            <h5 class="fw-bold mb-3">Payment Information</h5>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label">Payment Date</label>
                    <input type="date" name="payment_date"
                           class="form-control" value="{{ old('payment_date') }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Payment Status <span class="text-danger">*</span></label>

                    <select name="payment_status" class="form-select" required>
                        <option value="Pending" {{ old('payment_status', 'Pending') == 'Pending' ? 'selected' : '' }}>
                            Pending
                        </option>

                        <option value="Paid" {{ old('payment_status') == 'Paid' ? 'selected' : '' }}>
                            Paid
                        </option>
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="3"
                              placeholder="Additional payroll notes...">{{ old('notes') }}</textarea>
                </div>
            </div>

            <div class="d-flex gap-2 justify-content-end">
                <a href="/payroll" class="btn btn-secondary">Cancel</a>

                <button type="submit" class="btn-save">
                    <i class="bi bi-check-circle"></i> Save Payroll
                </button>
            </div>

        </form>
    </div>
</div>

<script>
    function calculateNetSalary() {
        const basic = parseFloat(document.getElementById('basic_salary').value) || 0;
        const allowances = parseFloat(document.getElementById('allowances').value) || 0;
        const bonus = parseFloat(document.getElementById('bonus').value) || 0;
        const deductions = parseFloat(document.getElementById('deductions').value) || 0;

        const net = basic + allowances + bonus - deductions;

        document.getElementById('net_salary').textContent = net.toFixed(2);
    }

    document.querySelectorAll(
        '#basic_salary, #allowances, #bonus, #deductions'
    ).forEach(input => {
        input.addEventListener('input', calculateNetSalary);
    });

    calculateNetSalary();
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
