<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Performance Reviews - Smart HRMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background-color: #f5f6fa;
            font-family: Arial, sans-serif;
        }

        .page-container {
            padding: 35px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .page-header h2 {
            font-weight: 700;
            color: #343a40;
        }

        .btn-add {
            background-color: #0d6efd;
            color: white;
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
        }

        .btn-add:hover {
            background-color: #0b5ed7;
            color: white;
        }

        .summary-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            height: 100%;
        }

        .summary-card h6 {
            color: #6c757d;
            margin-bottom: 10px;
        }

        .summary-card h3 {
            font-weight: 700;
            margin: 0;
        }

        .table-container {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-top: 25px;
        }

        .table th {
            background-color: #f1f3f5;
            white-space: nowrap;
        }

        .rating-badge {
            background-color: #e7f1ff;
            color: #0d6efd;
            padding: 6px 10px;
            border-radius: 20px;
            font-weight: 600;
        }

        .btn-action {
            padding: 5px 10px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
        }

        .btn-edit {
            background-color: #ffc107;
            color: #212529;
        }

        .btn-delete {
            background-color: #dc3545;
            color: white;
            border: none;
        }
    </style>
</head>

<body>

<div class="container-fluid page-container">

    <div class="page-header">
        <div>
            <h2>Performance Management</h2>
            <p class="text-muted mb-0">Manage and review employee performance.</p>
        </div>

        @if(in_array(auth()->user()->role, ['Administrator', 'HR Officer', 'Manager']))
            <a href="/performance-reviews/create" class="btn-add">
                <i class="bi bi-plus-circle"></i> Add Performance Review
            </a>
        @endif
    </div>

    <div class="mb-4">
        <a href="/dashboard" class="btn-back">
            <i class="bi bi-arrow-left"></i> Go Back
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-3">

        <div class="col-md-4">
            <div class="summary-card">
                <h6>Total Reviews</h6>
                <h3>{{ $performanceReviews->count() }}</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="summary-card">
                <h6>Average Rating</h6>
                <h3>
                    {{ $performanceReviews->count() > 0
                        ? number_format($performanceReviews->avg('rating'), 1) . ' / 5'
                        : '0 / 5' }}
                </h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="summary-card">
                <h6>Excellent Reviews</h6>
                <h3>{{ $performanceReviews->where('rating', 5)->count() }}</h3>
            </div>
        </div>

    </div>

    <div class="table-container">

        <h5 class="mb-3">Employee Performance Reviews</h5>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Employee</th>
                        <th>Review Period</th>
                        <th>Review Date</th>
                        <th>Rating</th>
                        <th>Reviewer</th>

                        @if(in_array(auth()->user()->role, ['Administrator', 'HR Officer']))
                            <th>Actions</th>
                        @endif
                    </tr>
                </thead>

                <tbody>

                    @forelse($performanceReviews as $review)

                        <tr>
                            <td>{{ $review->id }}</td>

                            <td>
                                {{ $review->employee->first_name ?? 'Unknown' }}
                                {{ $review->employee->last_name ?? '' }}
                            </td>

                            <td>{{ $review->review_period }}</td>

                            <td>
                                {{ \Carbon\Carbon::parse($review->review_date)->format('d M Y') }}
                            </td>

                            <td>
                                <span class="rating-badge">
                                    {{ $review->rating }} / 5
                                    <i class="bi bi-star-fill"></i>
                                </span>
                            </td>

                            <td>{{ $review->reviewer_name }}</td>

                            @if(in_array(auth()->user()->role, ['Administrator', 'HR Officer']))
                                <td>
                                    <a href="/performance-reviews/{{ $review->id }}/edit"
                                       class="btn-action btn-edit">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>

                                    <form action="/performance-reviews/{{ $review->id }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to delete this performance review?');">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-action btn-delete">
                                            <i class="bi bi-trash"></i> Delete
                                        </button>

                                    </form>
                                </td>
                            @endif
                        </tr>

                    @empty

                        <tr>
                            <td colspan="{{ in_array(auth()->user()->role, ['Administrator', 'HR Officer']) ? 7 : 6 }}"
                                class="text-center text-muted py-4">
                                <i class="bi bi-clipboard-data fs-2"></i>
                                <p class="mt-2 mb-0">No performance reviews found.</p>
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
