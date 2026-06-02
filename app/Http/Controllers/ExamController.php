<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\ExamResult;
use App\Models\Subject;
use App\Models\Classroom;
use App\Models\Student;
use App\Models\Grade;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    public function index(Request $request)
    {
        $query = Exam::with(['subject', 'classroom'])
            ->withCount('results');

        if ($request->filled('classroom_id')) $query->where('classroom_id', $request->classroom_id);
        if ($request->filled('subject_id'))   $query->where('subject_id', $request->subject_id);
        if ($request->filled('type'))          $query->where('type', $request->type);
        if ($request->filled('status'))        $query->where('status', $request->status);

        $exams      = $query->orderBy('exam_date', 'desc')->paginate(15)->withQueryString();
        $classrooms = Classroom::active()->orderBy('grade')->get();
        $subjects   = Subject::active()->orderBy('name')->get();

        return view('academic.exams.index', compact('exams', 'classrooms', 'subjects'));
    }

    public function create()
    {
        $classrooms = Classroom::active()->orderBy('grade')->get();
        $subjects   = Subject::active()->orderBy('name')->get();
        return view('academic.exams.create', compact('classrooms', 'subjects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'         => 'required|string|max:255',
            'subject_id'    => 'required|exists:subjects,id',
            'classroom_id'  => 'required|exists:classrooms,id',
            'type'          => 'required|in:quiz,midterm,final,assignment,practical',
            'exam_date'     => 'required|date',
            'start_time'    => 'nullable|date_format:H:i',
            'end_time'      => 'nullable|date_format:H:i',
            'total_marks'   => 'required|numeric|min:1',
            'passing_marks' => 'required|numeric|min:0',
        ]);

        $exam = Exam::create($request->all());
        return redirect()->route('exams.show', $exam)
            ->with('success', 'ការប្រឡងត្រូវបានបង្កើតដោយជោគជ័យ!');
    }

    public function show(Exam $exam)
    {
        $exam->load(['subject', 'classroom', 'results.student']);

        // Students without result yet
        $students = Student::active()
            ->where('classroom_id', $exam->classroom_id)
            ->orderBy('name')
            ->get();

        $existingResults = $exam->results->keyBy('student_id');

        $stats = [
            'total'   => $students->count(),
            'graded'  => $exam->results->count(),
            'average' => $exam->average_score,
            'highest' => $exam->results->max('marks_obtained') ?? 0,
            'lowest'  => $exam->results->min('marks_obtained') ?? 0,
            'pass_rate' => $exam->pass_rate,
        ];

        return view('academic.exams.show', compact('exam', 'students', 'existingResults', 'stats'));
    }

    public function edit(Exam $exam)
    {
        $classrooms = Classroom::active()->orderBy('grade')->get();
        $subjects   = Subject::active()->orderBy('name')->get();
        return view('academic.exams.edit', compact('exam', 'classrooms', 'subjects'));
    }

    public function update(Request $request, Exam $exam)
    {
        $request->validate([
            'title'         => 'required|string|max:255',
            'subject_id'    => 'required|exists:subjects,id',
            'classroom_id'  => 'required|exists:classrooms,id',
            'type'          => 'required|in:quiz,midterm,final,assignment,practical',
            'exam_date'     => 'required|date',
            'total_marks'   => 'required|numeric|min:1',
            'passing_marks' => 'required|numeric|min:0',
        ]);

        $exam->update($request->all());
        return redirect()->route('exams.show', $exam)
            ->with('success', 'ការប្រឡងត្រូវបានកែប្រែ!');
    }

    public function destroy(Exam $exam)
    {
        $exam->delete();
        return redirect()->route('exams.index')
            ->with('success', 'ការប្រឡងត្រូវបានលុប!');
    }

    /**
     * Save exam results (marks entry page).
     */
    public function saveResults(Request $request, Exam $exam)
    {
        $request->validate([
            'results'                    => 'required|array',
            'results.*.student_id'       => 'required|exists:students,id',
            'results.*.marks_obtained'   => 'nullable|numeric|min:0|max:'.$exam->total_marks,
            'results.*.is_absent'        => 'nullable|boolean',
        ]);

        $markedBy = auth()->user()->name ?? 'System';

        foreach ($request->results as $row) {
            $isAbsent = !empty($row['is_absent']);
            $marks    = $isAbsent ? null : ($row['marks_obtained'] ?? null);
            $grade    = ($marks !== null)
                ? ExamResult::calculateGrade((float)$marks, $exam->total_marks)
                : null;

            ExamResult::updateOrCreate(
                ['exam_id' => $exam->id, 'student_id' => $row['student_id']],
                [
                    'marks_obtained' => $marks,
                    'grade'          => $grade,
                    'is_absent'      => $isAbsent,
                    'remarks'        => $row['remarks'] ?? null,
                    'marked_by'      => $markedBy,
                ]
            );
        }

        // Mark exam as completed
        $exam->update(['status' => 'completed']);

        return redirect()->route('exams.show', $exam)
            ->with('success', 'ពិន្ទុប្រឡងត្រូវបានរក្សាទុក!');
    }
}
