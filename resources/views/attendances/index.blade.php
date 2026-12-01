@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Attendance Management</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if(Auth::user()->role === 'Employee')
        <h4>My Attendance</h4>

        <div class="mb-3">
            <form action="{{ url('/attendances/check-in') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-success">Check In</button>
            </form>

            <form action="{{ url('/attendances/check-out') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-warning">Check Out</button>
            </form>
        </div>
    @endif

    @if(in_array(Auth::user()->role, ['Administrator', 'HR Officer']))
        <a href="{{ url('/attendances/create') }}" class="btn btn-primary mb-3">
            Add Attendance
        </a>
    @endif

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Employee</th>
                <th>Date</th>
                <th>Check In</th>
                <th>Check Out</th>
                <th>Status</th>
                <th>Notes</th>
                @if(in_array(Auth::user()->role, ['Administrator', 'HR Officer']))
                    <th>Actions</th>
                @endif
            </tr>
        </thead>

        <tbody>
            @forelse($attendances as $attendance)
                <tr>
                    <td>
                        {{ $attendance->employee->first_name ?? '' }}
                        {{ $attendance->employee->last_name ?? '' }}
                    </td>
                    <td>{{ $attendance->attendance_date }}</td>
                    <td>{{ $attendance->check_in ?? '-' }}</td>
                    <td>{{ $attendance->check_out ?? '-' }}</td>
                    <td>{{ $attendance->status }}</td>
                    <td>{{ $attendance->notes ?? '-' }}</td>

                    @if(in_array(Auth::user()->role, ['Administrator', 'HR Officer']))
                        <td>
                            <a href="{{ url('/attendances/' . $attendance->id . '/edit') }}"
                               class="btn btn-sm btn-warning">Edit</a>

                            <form action="{{ url('/attendances/' . $attendance->id) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Are you sure you want to delete this attendance record?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">No attendance records found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
