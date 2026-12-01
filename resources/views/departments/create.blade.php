
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Department - Smart HRMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Add New Department</h2>
        
         <button type="button" class="btn btn-secondary" onclick="history.back()">
    <i class="bi bi-arrow-left"></i> Go Back
</button>

        <a href="/departments" class="btn btn-secondary">
            Back to Departments
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="/departments" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Department Name</label>

                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name') }}"
                        placeholder="Enter department name"
                        required
                    >

                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>

                    <textarea
                        name="description"
                        class="form-control"
                        rows="3"
                        placeholder="Enter department description"
                    >{{ old('description') }}</textarea>

                    @error('description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Location</label>

                    <input
                        type="text"
                        name="location"
                        class="form-control"
                        value="{{ old('location') }}"
                        placeholder="Enter department location"
                    >

                    @error('location')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Save Department
                </button>

                <a href="/departments" class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        </div>
    </div>

</div>

</body>
</html>
