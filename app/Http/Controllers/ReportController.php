<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    /**
     * Show reports page.
     */
    public function index()
    {
        return view('reports.index');
    }

    /**
     * Generate daily report.
     */
    public function daily(Request $request)
    {
        $date = $request->input('date', today()->format('Y-m-d'));
        
        $attendances = Attendance::with('student')
            ->whereDate('attendance_date', $date)
            ->orderBy('student_id')
            ->get();

        $summary = [
            'total' => $attendances->count(),
            'present' => $attendances->where('status', 'Present')->count(),
            'absent' => $attendances->where('status', 'Absent')->count(),
            'late' => $attendances->where('status', 'Late')->count(),
        ];

        return view('reports.daily', compact('attendances', 'date', 'summary'));
    }

    /**
     * Generate weekly report.
     */
    public function weekly(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfWeek()->format('Y-m-d'));
        $endDate = Carbon::parse($startDate)->endOfWeek()->format('Y-m-d');

        $students = Student::with(['attendances' => function($query) use ($startDate, $endDate) {
            $query->whereBetween('attendance_date', [$startDate, $endDate]);
        }])->get();

        return view('reports.weekly', compact('students', 'startDate', 'endDate'));
    }

    /**
     * Generate monthly report.
     */
    public function monthly(Request $request)
    {
        $month = $request->input('month', now()->format('Y-m'));
        $startDate = Carbon::parse($month)->startOfMonth();
        $endDate = Carbon::parse($month)->endOfMonth();

        $students = Student::with(['attendances' => function($query) use ($startDate, $endDate) {
            $query->whereBetween('attendance_date', [$startDate, $endDate]);
        }])->get();

        $studentsData = $students->map(function($student) {
            $totalDays = $student->attendances->count();
            $presentDays = $student->attendances->whereIn('status', ['Present', 'Late'])->count();
            $absentDays = $student->attendances->where('status', 'Absent')->count();
            $percentage = $totalDays > 0 ? round(($presentDays / $totalDays) * 100, 2) : 0;

            return [
                'student' => $student,
                'total_days' => $totalDays,
                'present_days' => $presentDays,
                'absent_days' => $absentDays,
                'percentage' => $percentage,
            ];
        });

        return view('reports.monthly', compact('studentsData', 'month', 'startDate', 'endDate'));
    }

    /**
     * Export daily report to PDF.
     */
    public function exportDailyPdf(Request $request)
    {
        $date = $request->input('date', today()->format('Y-m-d'));
        
        $attendances = Attendance::with('student')
            ->whereDate('attendance_date', $date)
            ->orderBy('student_id')
            ->get();

        $summary = [
            'total' => $attendances->count(),
            'present' => $attendances->where('status', 'Present')->count(),
            'absent' => $attendances->where('status', 'Absent')->count(),
            'late' => $attendances->where('status', 'Late')->count(),
        ];

        $pdf = Pdf::loadView('reports.pdf.daily', compact('attendances', 'date', 'summary'));
        
        return $pdf->download('daily-attendance-' . $date . '.pdf');
    }

    /**
     * Export monthly report to PDF.
     */
    public function exportMonthlyPdf(Request $request)
    {
        $month = $request->input('month', now()->format('Y-m'));
        $startDate = Carbon::parse($month)->startOfMonth();
        $endDate = Carbon::parse($month)->endOfMonth();

        $students = Student::with(['attendances' => function($query) use ($startDate, $endDate) {
            $query->whereBetween('attendance_date', [$startDate, $endDate]);
        }])->get();

        $studentsData = $students->map(function($student) {
            $totalDays = $student->attendances->count();
            $presentDays = $student->attendances->whereIn('status', ['Present', 'Late'])->count();
            $absentDays = $student->attendances->where('status', 'Absent')->count();
            $percentage = $totalDays > 0 ? round(($presentDays / $totalDays) * 100, 2) : 0;

            return [
                'student' => $student,
                'total_days' => $totalDays,
                'present_days' => $presentDays,
                'absent_days' => $absentDays,
                'percentage' => $percentage,
            ];
        });

        $pdf = Pdf::loadView('reports.pdf.monthly', compact('studentsData', 'month', 'startDate', 'endDate'));
        
        return $pdf->download('monthly-attendance-' . $month . '.pdf');
    }
}
