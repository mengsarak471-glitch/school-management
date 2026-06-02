<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Attendance;
use App\Models\Classroom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Student Statistics
        $totalStudents = Student::active()->count();
        $maleStudents = Student::active()->byGender('Male')->count();
        $femaleStudents = Student::active()->byGender('Female')->count();
        
        // Classroom Statistics
        $totalClassrooms = Classroom::count();
        $activeClassrooms = Classroom::where('is_active', true)->count();
        
        // Today's Attendance Statistics
        $todayAttendances = Attendance::whereDate('attendance_date', today())->get();
        $presentToday = $todayAttendances->whereIn('status', ['Present', 'Late'])->count();
        $absentToday = $todayAttendances->where('status', 'Absent')->count();
        $lateToday = $todayAttendances->where('status', 'Late')->count();
        
        // Attendance Rate Calculation
        $attendanceRate = $totalStudents > 0 
            ? round(($presentToday / $totalStudents) * 100, 2) 
            : 0;
        
        // Keep backward compatibility
        $attendancePercentage = $attendanceRate;
        
        // Recent Attendances — only those with an existing student
        $recentAttendances = Attendance::with(['student', 'student.classroom'])
            ->whereHas('student')
            ->orderBy('attendance_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        // Classroom Statistics with Student Count
        $classroomStats = Classroom::withCount('students')
            ->orderBy('students_count', 'desc')
            ->take(5)
            ->get();

        // Weekly Attendance Trend (Last 7 days)
        $weeklyTrend = $this->getWeeklyAttendanceTrend();

        // Top Performers (Highest Attendance %)
        $topPerformers = Student::active()
            ->where('attendance_percentage', '>', 0)
            ->orderBy('attendance_percentage', 'desc')
            ->take(5)
            ->get();

        // Students with Low Attendance (< 75%)
        $lowAttendance = Student::active()
            ->where('attendance_percentage', '<', 75)
            ->where('attendance_percentage', '>', 0)
            ->orderBy('attendance_percentage', 'asc')
            ->take(5)
            ->get();

        // Monthly Statistics
        $monthlyStats = $this->getMonthlyStatistics();

        return view('dashboard.index', compact(
            'totalStudents',
            'maleStudents',
            'femaleStudents',
            'totalClassrooms',
            'activeClassrooms',
            'presentToday',
            'absentToday',
            'lateToday',
            'attendanceRate',
            'attendancePercentage',
            'recentAttendances',
            'classroomStats',
            'weeklyTrend',
            'topPerformers',
            'lowAttendance',
            'monthlyStats'
        ));
    }

    /**
     * Get weekly attendance trend data.
     */
    private function getWeeklyAttendanceTrend()
    {
        $trend = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = today()->subDays($i);
            $attendances = Attendance::whereDate('attendance_date', $date)->get();
            
            $trend[] = [
                'date' => $date->format('M d'),
                'present' => $attendances->whereIn('status', ['Present', 'Late'])->count(),
                'absent' => $attendances->where('status', 'Absent')->count(),
                'late' => $attendances->where('status', 'Late')->count(),
            ];
        }
        
        return $trend;
    }

    /**
     * Get monthly statistics.
     */
    private function getMonthlyStatistics()
    {
        $startOfMonth = today()->startOfMonth();
        $endOfMonth = today()->endOfMonth();

        $monthlyAttendances = Attendance::whereBetween('attendance_date', [$startOfMonth, $endOfMonth])->get();

        return [
            'total_days' => today()->day,
            'present' => $monthlyAttendances->whereIn('status', ['Present', 'Late'])->count(),
            'absent' => $monthlyAttendances->where('status', 'Absent')->count(),
            'late' => $monthlyAttendances->where('status', 'Late')->count(),
            'rate' => $monthlyAttendances->count() > 0 
                ? round(($monthlyAttendances->whereIn('status', ['Present', 'Late'])->count() / $monthlyAttendances->count()) * 100, 2)
                : 0,
        ];
    }
}
