<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\Subject;
use App\Models\Classroom;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GradeController extends Controller
{
    /**
     * Grade report card — show all students' grades by period.
     */
    public function index(Request $request)
    {
        $period      = $request->input('period', $this->currentPeriod());
        $classroomId = $request->input('classroom_id');

        $classrooms = Classroom::active()->orderBy('grade')->get();

        $query = Grade::with(['student', 'subject', 'classroom'])
            ->where('period', $period);
        if ($classroomId) $query->where('classroom_id', $classroomId);

        $grades  = $query->orderBy('student_id')->get();
        $periods = $this->availablePeriods();

        // Build pivot: student → subject → grade
        $studentIds  = $grades->pluck('student_id')->unique();
        $students    = Student::whereIn('id', $studentIds)->with('classroom')->orderBy('name')->get();
        $subjects    = Subject::active()->when($classroomId, fn($q) => $q->where('classroom_id', $classroomId))->orderBy('name')->get();

        $pivot = [];
        foreach ($grades as $g) {
            $pivot[$g->student_id][$g->subject_id] = $g;
        }

        return view('academic.grades.index', compact(
            'students', 'subjects', 'pivot', 'period', 'periods', 'classrooms', 'classroomId'
        ));
    }

    /**
     * Enter / edit grades for a classroom × subject × period.
     */
    public function enter(Request $request)
    {
        $classroomId = $request->input('classroom_id');
        $subjectId   = $request->input('subject_id');
        $period      = $request->input('period', $this->currentPeriod());

        $classrooms  = Classroom::active()->orderBy('grade')->get();
        $subjects    = Subject::active()->orderBy('name')->get();

        $students = $classroomId
            ? Student::active()->where('classroom_id', $classroomId)->orderBy('name')->get()
            : collect();

        $existing = ($classroomId && $subjectId)
            ? Grade::where('classroom_id', $classroomId)
                   ->where('subject_id', $subjectId)
                   ->where('period', $period)
                   ->get()->keyBy('student_id')
            : collect();

        return view('academic.grades.enter', compact(
            'classrooms', 'subjects', 'students', 'existing',
            'classroomId', 'subjectId', 'period'
        ));
    }

    /**
     * Save entered grades.
     */
    public function save(Request $request)
    {
        $request->validate([
            'subject_id'       => 'required|exists:subjects,id',
            'classroom_id'     => 'required|exists:classrooms,id',
            'period'           => 'required|string',
            'grades'           => 'required|array',
            'grades.*.student_id' => 'required|exists:students,id',
            'grades.*.score'   => 'nullable|numeric|min:0|max:100',
        ]);

        $gradedBy = auth()->user()->name ?? 'System';

        foreach ($request->grades as $row) {
            $score = $row['score'] ?? null;
            $letter = ($score !== null) ? Grade::letterGrade((float)$score) : null;

            Grade::updateOrCreate(
                [
                    'student_id'   => $row['student_id'],
                    'subject_id'   => $request->subject_id,
                    'classroom_id' => $request->classroom_id,
                    'period'       => $request->period,
                ],
                [
                    'score'      => $score,
                    'grade'      => $letter,
                    'remarks'    => $row['remarks'] ?? null,
                    'graded_by'  => $gradedBy,
                ]
            );
        }

        return redirect()->route('grades.index', ['period' => $request->period, 'classroom_id' => $request->classroom_id])
            ->with('success', 'ពិន្ទុត្រូវបានរក្សាទុកដោយជោគជ័យ!');
    }

    /**
     * Analytics dashboard.
     */
    public function analytics(Request $request)
    {
        $period      = $request->input('period', $this->currentPeriod());
        $classroomId = $request->input('classroom_id');
        $classrooms  = Classroom::active()->orderBy('grade')->get();

        // Average per subject
        $subjectAvg = Grade::select('subject_id', DB::raw('AVG(score) as avg_score, COUNT(*) as total'))
            ->where('period', $period)
            ->when($classroomId, fn($q) => $q->where('classroom_id', $classroomId))
            ->groupBy('subject_id')
            ->with('subject')
            ->get();

        // Grade distribution
        $gradeDistribution = Grade::select('grade', DB::raw('COUNT(*) as count'))
            ->where('period', $period)
            ->when($classroomId, fn($q) => $q->where('classroom_id', $classroomId))
            ->groupBy('grade')
            ->orderBy('grade')
            ->get();

        // Top students
        $topStudents = Grade::select('student_id', DB::raw('AVG(score) as avg_score'))
            ->where('period', $period)
            ->when($classroomId, fn($q) => $q->where('classroom_id', $classroomId))
            ->groupBy('student_id')
            ->having('avg_score', '>=', 70)
            ->orderByDesc('avg_score')
            ->take(10)
            ->with('student')
            ->get();

        // Struggling students
        $strugglingStudents = Grade::select('student_id', DB::raw('AVG(score) as avg_score'))
            ->where('period', $period)
            ->when($classroomId, fn($q) => $q->where('classroom_id', $classroomId))
            ->groupBy('student_id')
            ->having('avg_score', '<', 50)
            ->orderBy('avg_score')
            ->take(10)
            ->with('student')
            ->get();

        $periods = $this->availablePeriods();

        return view('academic.grades.analytics', compact(
            'subjectAvg', 'gradeDistribution', 'topStudents', 'strugglingStudents',
            'period', 'periods', 'classrooms', 'classroomId'
        ));
    }

    private function currentPeriod(): string
    {
        $month = (int)date('m');
        $year  = date('Y');
        return $year . ($month <= 6 ? '-S1' : '-S2');
    }

    private function availablePeriods(): array
    {
        $year = (int)date('Y');
        return [
            ($year).'-S1'     => $year.' ឆមាស ១',
            ($year).'-S2'     => $year.' ឆមាស ២',
            ($year-1).'-S1'   => ($year-1).' ឆមាស ១',
            ($year-1).'-S2'   => ($year-1).' ឆមាស ២',
        ];
    }
}
