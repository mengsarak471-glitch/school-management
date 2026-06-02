<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Daily Attendance Report - {{ $date }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .summary {
            margin-bottom: 20px;
            display: table;
            width: 100%;
        }
        .summary-item {
            display: table-cell;
            padding: 10px;
            border: 1px solid #ddd;
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .badge {
            padding: 3px 8px;
            border-radius: 3px;
            color: white;
            font-weight: bold;
        }
        .badge-success { background-color: #28a745; }
        .badge-danger { background-color: #dc3545; }
        .badge-warning { background-color: #ffc107; color: #000; }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Daily Attendance Report</h1>
        <p>Date: {{ \Carbon\Carbon::parse($date)->format('F d, Y') }}</p>
        <p>Generated on: {{ now()->format('F d, Y h:i A') }}</p>
    </div>

    <div class="summary">
        <div class="summary-item">
            <strong>Total Students</strong><br>
            <span style="font-size: 20px;">{{ $summary['total'] }}</span>
        </div>
        <div class="summary-item">
            <strong>Present</strong><br>
            <span style="font-size: 20px; color: #28a745;">{{ $summary['present'] }}</span>
        </div>
        <div class="summary-item">
            <strong>Absent</strong><br>
            <span style="font-size: 20px; color: #dc3545;">{{ $summary['absent'] }}</span>
        </div>
        <div class="summary-item">
            <strong>Late</strong><br>
            <span style="font-size: 20px; color: #ffc107;">{{ $summary['late'] }}</span>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">#</th>
                <th width="15%">Student ID</th>
                <th width="30%">Student Name</th>
                <th width="15%">Status</th>
                <th width="35%">Note</th>
            </tr>
        </thead>
        <tbody>
            @forelse($attendances as $index => $attendance)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $attendance->student->student_id }}</td>
                <td>{{ $attendance->student->name }}</td>
                <td>
                    @if($attendance->status == 'Present')
                        <span class="badge badge-success">Present</span>
                    @elseif($attendance->status == 'Absent')
                        <span class="badge badge-danger">Absent</span>
                    @else
                        <span class="badge badge-warning">Late</span>
                    @endif
                </td>
                <td>{{ $attendance->note ?? '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center;">No attendance records for this date</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Student Attendance Management System</p>
    </div>
</body>
</html>
