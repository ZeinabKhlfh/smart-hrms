@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Edit Attendance</h1>

    <form action="{{ url('/attendances/' . $attendance->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="employee_id" class="form-label">Employee</label>
            <select name="employee_id" id="employee_id" class="form-control" required>
                <option value="">Select Employee</option>

                @foreach($employees as $employee)
                    <option value="{{ $employee->id }}"
                        {{ old('employee_id', $attendance->employee_id) == $employee->id ? 'selected' : '' }}>
                        {{ $employee->first_name }} {{ $employee->last_name }}
                    </option>
                @endforeach
            </select>
            @error('employee_id')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="attendance_date" class="form-label">Attendance Date</label>
            <input type="date" name="attendance_date" id="attendance_date"
                   class="form-control"
                   value="{{ old('attendance_date', $attendance->attendance_date) }}" required>
            @error('attendance_date')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="check_in" class="form-label">Check In</label>
            <input type="time" name="check_in" id="check_in" class="form-control"
                   value="{{ old('check_in', $attendance->check_in ? substr($attendance->check_in, 0, 5) : '') }}">
            @error('check_in')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="check_out" class="form-label">Check Out</label>
            <input type="time" name="check_out" id="check_out" class="form-control"
                   value="{{ old('check_out', $attendance->check_out ? substr($attendance->check_out, 0, 5) : '') }}">
            @error('check_out')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select name="status" id="status" class="form-control" required>
                @foreach(['Present', 'Absent', 'Late', 'Half Day'] as $status)
                    <option value="{{ $status }}"
                        {{ old('status', $attendance->status) == $status ? 'selected' : '' }}>
                        {{ $status }}
                    </option>
                @endforeach
            </select>
            @error('status')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="notes" class="form-label">Notes</label>
            <textarea name="notes" id="notes" class="form-control" rows="3">{{ old('notes', $attendance->notes) }}</textarea>
            @error('notes')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Update Attendance</button>
        <a href="{{ url('/attendances') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection