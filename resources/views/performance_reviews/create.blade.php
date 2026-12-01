<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Performance Review - Smart HRMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background-color: #f5f6fa;
            font-family: Arial, sans-serif;
        }

        .page-container {
            max-width: 950px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .form-container {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        }

        h2 {
            font-weight: 700;
            color: #343a40;
        }

        .form-label {
            font-weight: 600;
        }

        .form-control, .form-select {
            border-radius: 8px;
            padding: 10px;
        }

        .btn-save {
            background-color: #0d6efd;
            color: white;
            padding: 10px 22px;
            border: none;
            border-radius: 8px;
        }

        .btn-save:hover {
            background-color: #0b5ed7;
            color: white;
        }

        .btn-cancel {
            background-color: #6c757d;
            color: white;
            padding: 10px 22px;
            border-radius: 8px;
            text-decoration: none;
        }

        .btn-cancel:hover {
            background-color: #495057;
            color: white;
        }
    </style>
</head>

<body>

<div class="page-container">

    <div class="mb-4">
        <a href="/dashboard" class="btn-back">
            <i class="bi bi-arrow-left"></i> Go Back
        </a>
    </div>

    <div class="form-container">

        <h2 class="mb-2">Add Performance Review</h2>
        <p class="text-muted mb-4">Enter the employee's performance evaluation details.</p>

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Please correct the following errors:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/performance-reviews" method="POST">
            @csrf

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">
                        Employee <span class="text-danger">*</span>
                    </label>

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
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        Review Period <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="review_period"
                           class="form-control"
                           placeholder="Example: November 2026"
                           value="{{ old('review_period') }}"
                           required>

                    @error('review_period')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        Review Date <span class="text-danger">*</span>
                    </label>

                    <input type="date"
                           name="review_date"
                           class="form-control"
                           value="{{ old('review_date') }}"
                           required>

                    @error('review_date')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        Performance Rating <span class="text-danger">*</span>
                    </label>

                    <select name="rating" class="form-select" required>
                        <option value="">Select Rating</option>

                        @for($i = 1; $i <= 5; $i++)
                            <option value="{{ $i }}"
                                {{ old('rating') == $i ? 'selected' : '' }}>
                                {{ $i }} - {{ [
                                    1 => 'Poor',
                                    2 => 'Needs Improvement',
                                    3 => 'Satisfactory',
                                    4 => 'Very Good',
                                    5 => 'Excellent'
                                ][$i] }}
                            </option>
                        @endfor
                    </select>

                    @error('rating')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label">Strengths</label>

                    <textarea name="strengths"
                              class="form-control"
                              rows="3"
                              placeholder="Describe the employee's strengths...">{{ old('strengths') }}</textarea>

                    @error('strengths')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label">Areas for Improvement</label>

                    <textarea name="areas_for_improvement"
                              class="form-control"
                              rows="3"
                              placeholder="Describe areas where the employee can improve...">{{ old('areas_for_improvement') }}</textarea>

                    @error('areas_for_improvement')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label">Additional Comments</label>

                    <textarea name="comments"
                              class="form-control"
                              rows="3"
                              placeholder="Additional feedback or recommendations...">{{ old('comments') }}</textarea>

                    @error('comments')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Reviewer Name</label>

                    <input type="text"
                           class="form-control"
                           value="{{ auth()->user()->name }}"
                           readonly>

                    <small class="text-muted">
                        Automatically taken from the logged-in account.
                    </small>
                </div>

            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn-save">
                    <i class="bi bi-check-circle"></i> Save Performance Review
                </button>

                <a href="/performance-reviews" class="btn-cancel">
                    Cancel
                </a>
            </div>

        </form>

    </div>

</div>

</body>
</html>
