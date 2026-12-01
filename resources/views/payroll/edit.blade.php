<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Payroll | Smart HRMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="main-content">
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-pencil-square"></i> Edit Payroll</h2>

            <a href="/dashboard" class="btn-back">
                <i class="bi bi-arrow-left"></i> Go Back
            </a>
        </div>

        <div class="content-card p-4">

            <form action="/payroll/{{ $payroll->id }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">

                    <!-- Employee -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Employee</label>
                        <select name="employee_id" class="form-select" required>
                            <option value="">Select Employee</option>

                            @foreach($employees as $employee)
                                <option value="{{ $employee->id }}"
                                    {{ old('employee_id', $payroll->employee_id) == $employee->id ? 'selected' : '' }}>
                                    {{ $employee->first_name }} {{ $employee->last_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('employee_id')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Payroll Month -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Payroll Month</label>
                        <input
                            type="text"
                            name="payroll_month"
                            class="form-control"
                            placeholder="YYYY-MM (Example: 2026-11)"
                            value="{{ old('payroll_month', $payroll->payroll_month) }}"
                            pattern="[0-9]{4}-(0[1-9]|1[0-2])"
                            title="Enter the month in YYYY-MM format."
                            required
                        >
                        @error('payroll_month')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Basic Salary -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Basic Salary</label>
                        <input
                            type="number"
                            name="basic_salary"
                            id="basic_salary"
                            class="form-control salary-input"
                            step="0.01"
                            min="0"
                            value="{{ old('basic_salary', $payroll->basic_salary) }}"
                            required
                        >
                        @error('basic_salary')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Allowances -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Allowances</label>
                        <input
                            type="number"
                            name="allowances"
                            id="allowances"
                            class="form-control salary-input"
                            step="0.01"
                            min="0"
                            value="{{ old('allowances', $payroll->allowances) }}"
                        >
                        @error('allowances')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Bonus -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Bonus</label>
                        <input
                            type="number"
                            name="bonus"
                            id="bonus"
                            class="form-control salary-input"
                            step="0.01"
                            min="0"
                            value="{{ old('bonus', $payroll->bonus) }}"
                        >
                        @error('bonus')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Deductions -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Deductions</label>
                        <input
                            type="number"
                            name="deductions"
                            id="deductions"
                            class="form-control salary-input"
                            step="0.01"
                            min="0"
                            value="{{ old('deductions', $payroll->deductions) }}"
                        >
                        @error('deductions')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Net Salary -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Estimated Net Salary</label>
                        <input
                            type="text"
                            id="net_salary"
                            class="form-control"
                            value="{{ number_format($payroll->net_salary, 2, '.', '') }}"
                            readonly
                        >
                        <small class="text-muted">
                            Automatically calculated.
                        </small>
                    </div>

                    <!-- Payment Date -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Payment Date</label>
                        <input
                            type="date"
                            name="payment_date"
                            class="form-control"
                            value="{{ old('payment_date', $payroll->payment_date) }}"
                        >
                        @error('payment_date')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Payment Status -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Payment Status</label>
                        <select name="payment_status" class="form-select" required>
                            <option value="Pending"
                                {{ old('payment_status', $payroll->payment_status) == 'Pending' ? 'selected' : '' }}>
                                Pending
                            </option>

                            <option value="Paid"
                                {{ old('payment_status', $payroll->payment_status) == 'Paid' ? 'selected' : '' }}>
                                Paid
                            </option>
                        </select>
                        @error('payment_status')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Notes -->
                    <div class="col-12 mb-3">
                        <label class="form-label">Notes</label>
                        <textarea
                            name="notes"
                            class="form-control"
                            rows="4"
                        >{{ old('notes', $payroll->notes) }}</textarea>
                        @error('notes')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="d-flex gap-2 mt-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> Update Payroll
                    </button>

                    <a href="/payroll" class="btn btn-secondary">
                        Cancel
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
    function calculateNetSalary() {
        const basic = parseFloat(document.getElementById('basic_salary').value) || 0;
        const allowances = parseFloat(document.getElementById('allowances').value) || 0;
        const bonus = parseFloat(document.getElementById('bonus').value) || 0;
        const deductions = parseFloat(document.getElementById('deductions').value) || 0;

        const net = basic + allowances + bonus - deductions;

        document.getElementById('net_salary').value = net.toFixed(2);
    }

    document.querySelectorAll('.salary-input').forEach(input => {
        input.addEventListener('input', calculateNetSalary);
    });

    calculateNetSalary();
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
