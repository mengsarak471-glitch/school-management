@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4">Attendance History</h2>

    <!-- Filter Form -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('attendance.history') }}" method="GET" class="row g-3">
                <div class="col-md-3">
                    <label for="date" class="form-label">Date</label>
                    <input type="date" name="date" id="date" class="form-control" value="{{ request('date') }}">
                </div>
                <div class="col-md-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="Present" {{ request('status') == 'Present' ? 'selected' : '' }}>Present</option>
                        <option value="Absent" {{ request('status') == 'Absent' ? 'selected' : '' }}>Absent</option>
                        <option value="Late" {{ request('status') == 'Late' ? 'selected' : '' }}>Late</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="student" class="form-label">Student Name</label>
                    <input type="text" name="student" id="student" class="form-control" 
                           placeholder="Search by name..." value="{{ request('student') }}">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Attendance Records -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="bi bi-clock-history"></i> Attendance Records</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Student ID</th>
                            <th>Student Name</th>
                            <th>Status</th>
                            <th>Note</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attendances as $attendance)
                        <tr>
                            <td>{{ $attendance->attendance_date->format('M d, Y') }}</td>
                            <td>{{ $attendance->student->student_id }}</td>
                            <td>
                                @if($attendance->student->photo)
                                    <img src="{{ asset('storage/' . $attendance->student->photo) }}" 
                                         alt="{{ $attendance->student->name }}" 
                                         class="student-photo me-2">
                                @endif
                                <a href="{{ route('students.show', $attendance->student) }}">
                                    {{ $attendance->student->name }}
                                </a>
                            </td>
                            <td>
                                @if($attendance->status == 'Present')
                                    <span class="badge bg-success">Present</span>
                                @elseif($attendance->status == 'Absent')
                                    <span class="badge bg-danger">Absent</span>
                                @else
                                    <span class="badge bg-warning">Late</span>
                                @endif
                            </td>
                            <td>{{ $attendance->note ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">No attendance records found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-3">
                {{ $attendances->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
