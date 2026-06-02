@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Monthly Attendance Report</h2>
        <div>
            <a href="{{ route('reports.monthly.pdf', ['month' => $month]) }}" 
               class="btn btn-danger" target="_blank">
                <i class="bi bi-file-pdf"></i> Export PDF
            </a>
            <button onclick="window.print()" class="btn btn-secondary">
                <i class="bi bi-printer"></i> Print
            </button>
        </div>
    </div>

    <!-- Report Details -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="bi bi-calendar-month"></i> 
                Attendance for {{ $startDate->format('F Y') }}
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
                            <th>Percentage</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($studentsData as $index => $data)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $data['student']->student_id }}</td>
                            <td>
                                <a href="{{ route('students.show', $data['student']) }}">
                                    {{ $data['student']->name }}
                                </a>
                            </td>
                            <td>{{ $data['total_days'] }}</td>
                            <td><span class="badge bg-success">{{ $data['present_days'] }}</span></td>
                            <td><span class="badge bg-danger">{{ $data['absent_days'] }}</span></td>
                            <td>
                                @if($data['percentage'] >= 75)
                                    <span class="badge bg-success">{{ $data['percentage'] }}%</span>
                                @elseif($data['percentage'] >= 50)
                                    <span class="badge bg-warning">{{ $data['percentage'] }}%</span>
                                @else
                                    <span class="badge bg-danger">{{ $data['percentage'] }}%</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">No attendance records for this month</td>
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
