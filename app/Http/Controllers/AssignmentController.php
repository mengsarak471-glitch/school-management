<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Subject;
use App\Models\Classroom;
use App\Models\Student;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Assignment::with(['subject', 'classroom'])->withCount('submissions');

        if ($request->filled('classroom_id')) $query->where('classroom_id', $request->classroom_id);
        if ($request->filled('subject_id'))   $query->where('subject_id', $request->subject_id);
        if ($request->filled('status'))       $query->where('status', $request->status);

        $assignments = $query->orderBy('due_date', 'desc')->paginate(15)->withQueryString();
        $classrooms  = Classroom::active()->orderBy('grade')->get();
        $subjects    = Subject::active()->orderBy('name')->get();

        return view('academic.assignments.index', compact('assignments', 'classrooms', 'subjects'));
    }

    public function create()
    {
        $classrooms = Classroom::active()->orderBy('grade')->get();
        $subjects   = Subject::active()->orderBy('name')->get();
        return view('academic.assignments.create', compact('classrooms', 'subjects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            'subject_id'   => 'required|exists:subjects,id',
            'classroom_id' => 'required|exists:classrooms,id',
            'assigned_date'=> 'required|date',
            'due_date'     => 'required|date|after_or_equal:assigned_date',
            'total_marks'  => 'required|numeric|min:1',
            'description'  => 'nullable|string',
        ]);

        $assignment = Assignment::create($request->all());
        return redirect()->route('assignments.show', $assignment)
            ->with('success', 'ផ្ទះការត្រូវបានបង្កើត!');
    }

    public function show(Assignment $assignment)
    {
        $assignment->load(['subject', 'classroom']);

        $students = Student::active()
            ->where('classroom_id', $assignment->classroom_id)
            ->orderBy('name')
            ->get();

        $submissions = $assignment->submissions()->with('student')->get()->keyBy('student_id');

        $stats = [
            'total'     => $students->count(),
            'submitted' => $submissions->whereIn('submission_status', ['submitted', 'late'])->count(),
            'late'      => $submissions->where('submission_status', 'late')->count(),
            'missing'   => $submissions->where('submission_status', 'missing')->count(),
            'avg_marks' => round($submissions->whereNotNull('marks_obtained')->avg('marks_obtained') ?? 0, 1),
        ];

        return view('academic.assignments.show', compact('assignment', 'students', 'submissions', 'stats'));
    }

    public function edit(Assignment $assignment)
    {
        $classrooms = Classroom::active()->orderBy('grade')->get();
        $subjects   = Subject::active()->orderBy('name')->get();
        return view('academic.assignments.edit', compact('assignment', 'classrooms', 'subjects'));
    }

    public function update(Request $request, Assignment $assignment)
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            'subject_id'   => 'required|exists:subjects,id',
            'classroom_id' => 'required|exists:classrooms,id',
            'assigned_date'=> 'required|date',
            'due_date'     => 'required|date',
            'total_marks'  => 'required|numeric|min:1',
        ]);

        $assignment->update($request->all());
        return redirect()->route('assignments.show', $assignment)
            ->with('success', 'ផ្ទះការត្រូវបានកែប្រែ!');
    }

    public function destroy(Assignment $assignment)
    {
        $assignment->delete();
        return redirect()->route('assignments.index')
            ->with('success', 'ផ្ទះការត្រូវបានលុប!');
    }

    /**
     * Save submission grades.
     */
    public function saveSubmissions(Request $request, Assignment $assignment)
    {
        $request->validate([
            'submissions'                       => 'required|array',
            'submissions.*.student_id'          => 'required|exists:students,id',
            'submissions.*.submission_status'   => 'required|in:pending,submitted,late,missing',
            'submissions.*.marks_obtained'      => 'nullable|numeric|min:0',
        ]);

        foreach ($request->submissions as $row) {
            $marks = $row['marks_obtained'] ?? null;
            $grade = ($marks !== null && $assignment->total_marks > 0)
                ? \App\Models\Grade::letterGrade(($marks / $assignment->total_marks) * 100)
                : null;

            AssignmentSubmission::updateOrCreate(
                ['assignment_id' => $assignment->id, 'student_id' => $row['student_id']],
                [
                    'submission_status' => $row['submission_status'],
                    'marks_obtained'    => $marks,
                    'grade'             => $grade,
                    'feedback'          => $row['feedback'] ?? null,
                    'submitted_at'      => in_array($row['submission_status'], ['submitted','late']) ? today() : null,
                ]
            );
        }

        $assignment->update(['status' => 'graded']);
        return redirect()->route('assignments.show', $assignment)
            ->with('success', 'ការវាយតម្លៃផ្ទះការត្រូវបានរក្សាទុក!');
    }
}
