<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Job Vacancy | Smart HRMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>

<div class="main-content container-fluid p-4">

    <h2 class="fw-bold mb-2">Add Job Vacancy</h2>
    <p class="text-muted mb-4">Enter the details of the new job opportunity.</p>

    <!-- Go Back Button -->
    <div class="mb-4">
        <a href="/dashboard" class="btn-back">
            <i class="bi bi-arrow-left"></i> Go Back
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <form action="/job-vacancies" method="POST">
                @csrf

                <!-- Job Title -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Job Title *</label>
                    <input type="text" name="job_title"
                           class="form-control"
                           value="{{ old('job_title') }}"
                           placeholder="e.g. HR Officer"
                           required>
                    @error('job_title')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Department -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Department</label>
                    <select name="department_id" class="form-select">
                        <option value="">Select Department</option>

                        @foreach($departments as $department)
                            <option value="{{ $department->id }}"
                                {{ old('department_id') == $department->id ? 'selected' : '' }}>
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('department_id')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Job Description -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Job Description</label>
                    <textarea name="description" class="form-control" rows="4"
                              placeholder="Describe the job responsibilities...">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Requirements -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Requirements</label>
                    <textarea name="requirements" class="form-control" rows="4"
                              placeholder="Enter the required qualifications and skills...">{{ old('requirements') }}</textarea>
                    @error('requirements')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">

                    <!-- Location -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Location</label>
                        <input type="text" name="location"
                               class="form-control"
                               value="{{ old('location') }}"
                               placeholder="e.g. Beirut">
                        @error('location')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Employment Type -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Employment Type *</label>
                        <select name="employment_type" class="form-select" required>
                            <option value="Full-time" {{ old('employment_type', 'Full-time') == 'Full-time' ? 'selected' : '' }}>Full-time</option>
                            <option value="Part-time" {{ old('employment_type') == 'Part-time' ? 'selected' : '' }}>Part-time</option>
                            <option value="Contract" {{ old('employment_type') == 'Contract' ? 'selected' : '' }}>Contract</option>
                            <option value="Internship" {{ old('employment_type') == 'Internship' ? 'selected' : '' }}>Internship</option>
                        </select>
                        @error('employment_type')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Number of Vacancies -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Number of Positions *</label>
                        <input type="number" name="vacancies"
                               class="form-control"
                               value="{{ old('vacancies', 1) }}"
                               min="1" required>
                        @error('vacancies')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Application Deadline -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Application Deadline</label>
                        <input type="date" name="deadline"
                               class="form-control"
                               value="{{ old('deadline') }}"
                               min="{{ date('Y-m-d') }}">
                        @error('deadline')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Status *</label>
                        <select name="status" class="form-select" required>
                            <option value="Open" {{ old('status', 'Open') == 'Open' ? 'selected' : '' }}>Open</option>
                            <option value="Closed" {{ old('status') == 'Closed' ? 'selected' : '' }}>Closed</option>
                            <option value="On Hold" {{ old('status') == 'On Hold' ? 'selected' : '' }}>On Hold</option>
                        </select>
                        @error('status')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <!-- Buttons -->
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-save"></i> Save Job Vacancy
                    </button>

                    <a href="/job-vacancies" class="btn btn-secondary px-4">
                        Cancel
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

</body>
</html>
