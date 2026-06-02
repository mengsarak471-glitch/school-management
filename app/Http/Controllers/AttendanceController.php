<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Attendance;
use App\Models\Classroom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    /**
     * Show the daily attendance marking page.
     */
    public function index(Request $request)
    {
        $date        = $request->input('date', today()->format('Y-m-d'));
        $classroomId = $request->input('classroom_id');

        $classrooms = Classroom::active()->orderBy('grade')->orderBy('name')->get();

        // Load students filtered by classroom
        $query = Student::active()->with('classroom')->orderBy('name');
        if ($classroomId) {
            $query->where('classroom_id', $classroomId);
        }
        $students = $query->get();

        // Load existing attendance for this date
        $attendances = Attendance::whereDate('attendance_date', $date)
            ->when($classroomId, fn($q) => $q->whereHas('student', fn($s) => $s->where('classroom_id', $classroomId)))
            ->get()
            ->keyBy('student_id');

        // Summary counts for this date
        $summary = [
            'present' => $attendances->whereIn('status', ['Present', 'Late'])->count(),
            'absent'  => $attendances->where('status', 'Absent')->count(),
            'late'    => $attendances->where('status', 'Late')->count(),
            'total'   => $students->count(),
        ];

        return view('attendance.index', compact(
            'students', 'date', 'attendances', 'classrooms', 'classroomId', 'summary'
        ));
    }

    /**
     * Save attendance records (upsert).
     */
    public function store(Request $request)
    {
        $request->validate([
            'attendance_date'              => 'required|date',
            'attendances'                  => 'required|array',
            'attendances.*.student_id'     => 'required|exists:students,id',
            'attendances.*.status'         => 'required|in:Present,Absent,Late',
            'attendances.*.check_in_time'  => 'nullable|date_format:H:i',
            'attendances.*.note'           => 'nullable|string|max:255',
        ]);

        // Always use plain Y-m-d string — avoids datetime cast mismatch
        $date     = Carbon::parse($request->attendance_date)->format('Y-m-d');
        $markedBy = auth()->user()->name ?? 'System';

        foreach ($request->attendances as $row) {
            $status      = $row['status'];
            $checkInTime = $row['check_in_time'] ?? null;
            $isLate      = $status === 'Late';
            $lateMinutes = 0;

            if ($isLate && $checkInTime) {
                $checkIn     = Carbon::createFromFormat('H:i', $checkInTime);
                $schoolStart = Carbon::createFromFormat('H:i', '07:30');
                $lateMinutes = max(0, (int) $schoolStart->diffInMinutes($checkIn, false));
            }

            // Use DB::table to bypass Eloquent casting issues with SQLite
            $existing = \DB::table('attendances')
                ->where('student_id', $row['student_id'])
                ->whereDate('attendance_date', $date)
                ->first();

            $payload = [
                'status'         => $status,
                'check_in_time'  => $checkInTime,
                'is_late'        => $isLate ? 1 : 0,
                'late_minutes'   => $lateMinutes,
                'note'           => $row['note'] ?? null,
                'marked_by'      => $markedBy,
                'updated_at'     => now(),
            ];

            if ($existing) {
                \DB::table('attendances')
                    ->where('id', $existing->id)
                    ->update($payload);
            } else {
                \DB::table('attendances')->insert(array_merge($payload, [
                    'student_id'      => $row['student_id'],
                    'attendance_date' => $date,
                    'created_at'      => now(),
                ]));
            }
        }

        return redirect()
            ->route('attendance.index', [
                'date'         => $date,
                'classroom_id' => $request->classroom_id,
            ])
            ->with('success', 'វត្តមានថ្ងៃទី ' . Carbon::parse($date)->format('d/m/Y') . ' បានរក្សាទុកដោយជោគជ័យ!');
    }

    /**
     * Monthly calendar view — shows each student's attendance per day in a month.
     */
    public function monthly(Request $request)
    {
        $month       = (int) $request->input('month', now()->month);
        $year        = (int) $request->input('year',  now()->year);
        $classroomId = $request->input('classroom_id');

        $classrooms  = Classroom::active()->orderBy('grade')->orderBy('name')->get();

        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate   = $startDate->copy()->endOfMonth();
        $daysInMonth = $startDate->daysInMonth;

        // Students
        $query = Student::active()->with('classroom')->orderBy('name');
        if ($classroomId) {
            $query->where('classroom_id', $classroomId);
        }
        $students = $query->get();

        // All attendance records for this month
        $records = Attendance::whereBetween('attendance_date', [$startDate, $endDate])
            ->when($classroomId, fn($q) => $q->whereHas('student', fn($s) => $s->where('classroom_id', $classroomId)))
            ->get();

        // Build a lookup: [student_id][day] => status
        $lookup = [];
        foreach ($records as $rec) {
            $day = (int) Carbon::parse($rec->attendance_date)->format('j');
            $lookup[$rec->student_id][$day] = $rec->status;
        }

        // Per-student summary
        $studentSummary = [];
        foreach ($students as $student) {
            $present = 0; $absent = 0; $late = 0;
            for ($d = 1; $d <= $daysInMonth; $d++) {
                $status = $lookup[$student->id][$d] ?? null;
                if ($status === 'Present') $present++;
                elseif ($status === 'Late')    { $present++; $late++; }
                elseif ($status === 'Absent')  $absent++;
            }
            $studentSummary[$student->id] = compact('present', 'absent', 'late');
        }

        return view('attendance.monthly', compact(
            'students', 'classrooms', 'classroomId',
            'month', 'year', 'daysInMonth', 'startDate',
            'lookup', 'studentSummary'
        ));
    }

    /**
     * Attendance history list.
     */
    public function history(Request $request)
    {
        $query = Attendance::with(['student', 'student.classroom']);

        if ($request->filled('date')) {
            $query->whereDate('attendance_date', $request->date);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('student')) {
            $query->whereHas('student', fn($q) => $q->where('name', 'like', '%'.$request->student.'%'));
        }
        if ($request->filled('classroom_id')) {
            $query->whereHas('student', fn($q) => $q->where('classroom_id', $request->classroom_id));
        }

        $attendances = $query->orderBy('attendance_date', 'desc')->paginate(25)->withQueryString();
        $classrooms  = Classroom::active()->orderBy('grade')->get();

        return view('attendance.history', compact('attendances', 'classrooms'));
    }
}
