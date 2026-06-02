@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Weekly Attendance Report</h2>
        <button onclick="window.print()" class="btn btn-secondary">
            <i class="bi bi-printer"></i> Print
        </button>
    </div>

    <!-- Report Details -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="bi bi-calendar-week"></i> 
                Attendance from {{ \Carbon\Carbon::parse($startDate)->format('M d, Y') }} 
                to {{ \Carbon\Carbon::parse($endDate)->format('M d, Y') }}
            </h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Student ID</th>
                            <th>Student Name</th>
                            <th>Total Days</th>
                            <th>Present</th>
                            <th>Absent</th>
                            <th>Late</th>
                            <th>Percentage</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $index => $student)
                        @php
                            $totalDays = $student->attendances->count();
                            $presentDays = $student->attendances->where('status', 'Present')->count();
                            $absentDays = $student->attendances->where('status', 'Absent')->count();
                            $lateDays = $student->attendances->where('status', 'Late')->count();
                            $percentage = $totalDays > 0 ? round((($presentDays + $lateDays) / $totalDays) * 100, 2) : 0;
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $student->student_id }}</td>
                            <td>
                                <a href="{{ route('students.show', $student) }}">
                                    {{ $student->name }}
                                </a>
                            </td>
                            <td>{{ $totalDays }}</td>
                            <td><span class="badge bg-success">{{ $presentDays }}</span></td>
                            <td><span class="badge bg-danger">{{ $absentDays }}</span></td>
                            <td><span class="badge bg-warning">{{ $lateDays }}</span></td>
                            <td>
                                @if($percentage >= 75)
                                    <span class="badge bg-success">{{ $percentage }}%</span>
                                @elseif($percentage >= 50)
                                    <span class="badge bg-warning">{{ $percentage }}%</span>
                                @else
                                    <span class="badge bg-danger">{{ $percentage }}%</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">No students found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('reports.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to Reports
        </a>
    </div>
</div>
@endsection
