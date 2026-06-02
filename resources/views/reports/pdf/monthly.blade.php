<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Monthly Attendance Report - {{ $month }}</title>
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
        <h1>Monthly Attendance Report</h1>
        <p>Month: {{ $startDate->format('F Y') }}</p>
        <p>Generated on: {{ now()->format('F d, Y h:i A') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">#</th>
                <th width="12%">Student ID</th>
                <th width="25%">Student Name</th>
                <th width="12%">Total Days</th>
                <th width="12%">Present</th>
                <th width="12%">Absent</th>
                <th width="12%">Percentage</th>
            </tr>
        </thead>
        <tbody>
            @forelse($studentsData as $index => $data)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $data['student']->student_id }}</td>
                <td>{{ $data['student']->name }}</td>
                <td>{{ $data['total_days'] }}</td>
                <td><span class="badge badge-success">{{ $data['present_days'] }}</span></td>
                <td><span class="badge badge-danger">{{ $data['absent_days'] }}</span></td>
                <td>
                    @if($data['percentage'] >= 75)
                        <span class="badge badge-success">{{ $data['percentage'] }}%</span>
                    @elseif($data['percentage'] >= 50)
                        <span class="badge badge-warning">{{ $data['percentage'] }}%</span>
                    @else
                        <span class="badge badge-danger">{{ $data['percentage'] }}%</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center;">No attendance records for this month</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Student Attendance Management System</p>
    </div>
</body>
</html>
