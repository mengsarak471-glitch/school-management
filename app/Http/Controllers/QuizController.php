<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\QuizAttempt;
use App\Models\QuizAnswer;
use App\Models\Subject;
use App\Models\Classroom;
use App\Models\Student;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    /* ──────────────────────────────────────────────────────────
     |  ADMIN: Quiz List (manage)
     * ────────────────────────────────────────────────────────── */
    public function index()
    {
        $quizzes = Quiz::with(['subject', 'classroom'])
            ->withCount('questions')
            ->latest()
            ->paginate(12);

        $classrooms = Classroom::active()->orderBy('grade')->get();
        $subjects   = Subject::active()->orderBy('name')->get();

        return view('quiz.index', compact('quizzes', 'classrooms', 'subjects'));
    }

    public function create()
    {
        $classrooms = Classroom::active()->orderBy('grade')->get();
        $subjects   = Subject::active()->orderBy('name')->get();
        return view('quiz.create', compact('classrooms', 'subjects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'            => 'required|string|max:255',
            'duration_minutes' => 'required|integer|min:1',
            'total_marks'      => 'required|integer|min:1',
            'passing_score'    => 'required|numeric|min:0|max:100',
        ]);

        $quiz = Quiz::create($request->all());
        return redirect()->route('quiz.questions.create', $quiz)
            ->with('success', 'Quiz បានបង្កើត! សូមបន្ថែមមតិ.');
    }

    public function destroy(Quiz $quiz)
    {
        $quiz->delete();
        return redirect()->route('quiz.index')->with('success', 'Quiz បានលុប!');
    }

    /* ──────────────────────────────────────────────────────────
     |  QUESTIONS management
     * ────────────────────────────────────────────────────────── */
    public function questionsCreate(Quiz $quiz)
    {
        return view('quiz.questions', compact('quiz'));
    }

    public function questionsStore(Request $request, Quiz $quiz)
    {
        $request->validate([
            'questions'                  => 'required|array|min:1',
            'questions.*.question'       => 'required|string',
            'questions.*.option_a'       => 'required|string',
            'questions.*.option_b'       => 'required|string',
            'questions.*.option_c'       => 'required|string',
            'questions.*.option_d'       => 'required|string',
            'questions.*.correct_option' => 'required|in:A,B,C,D',
        ]);

        $quiz->questions()->delete();

        foreach ($request->questions as $i => $q) {
            $quiz->questions()->create([
                'question'       => $q['question'],
                'option_a'       => $q['option_a'],
                'option_b'       => $q['option_b'],
                'option_c'       => $q['option_c'],
                'option_d'       => $q['option_d'],
                'correct_option' => $q['correct_option'],
                'explanation'    => $q['explanation'] ?? null,
                'marks'          => $q['marks'] ?? 1,
                'order'          => $i + 1,
            ]);
        }

        // Activate quiz automatically once it has questions
        $quiz->update(['status' => 'active']);

        return redirect()->route('quiz.index')
            ->with('success', 'Questions saved! Quiz is now active.');
    }

    /* ──────────────────────────────────────────────────────────
     |  STUDENT: Take Quiz
     * ────────────────────────────────────────────────────────── */
    public function take(Quiz $quiz)
    {
        // Get first active student (demo) — in production, use Auth::user()->student
        $student = Student::active()->first();
        if (!$student) {
            return redirect()->route('quiz.index')
                ->with('error', 'មិនមានសិស្សសកម្ម');
        }

        // Check if already attempted
        $existing = $quiz->attemptByStudent($student->id);
        if ($existing && $existing->status === 'completed') {
            return redirect()->route('quiz.result', [$quiz, $existing]);
        }

        // Create or resume attempt
        $attempt = $existing ?? QuizAttempt::create([
            'quiz_id'    => $quiz->id,
            'student_id' => $student->id,
            'status'     => 'in_progress',
            'started_at' => now(),
            'total_marks' => $quiz->total_marks,
        ]);

        $questions = $quiz->shuffle_questions
            ? $quiz->questions()->get()->shuffle()
            : $quiz->questions()->get();

        // Load existing answers
        $existingAnswers = $attempt->answers()->pluck('selected_option', 'question_id');

        return view('quiz.take', compact('quiz', 'student', 'attempt', 'questions', 'existingAnswers'));
    }

    /* ──────────────────────────────────────────────────────────
     |  STUDENT: Submit Quiz
     * ────────────────────────────────────────────────────────── */
    public function submit(Request $request, Quiz $quiz)
    {
        $student = Student::active()->first();
        $attempt = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('student_id', $student->id)
            ->firstOrFail();

        if ($attempt->status === 'completed') {
            return redirect()->route('quiz.result', [$quiz, $attempt]);
        }

        $questions = $quiz->questions()->get();
        $answers   = $request->input('answers', []);
        $correct   = 0;
        $wrong     = 0;
        $unanswered = 0;

        // Clear previous answers
        $attempt->answers()->delete();

        foreach ($questions as $q) {
            $selected  = $answers[$q->id] ?? null;
            $isCorrect = $selected && $selected === $q->correct_option;

            QuizAnswer::create([
                'attempt_id'      => $attempt->id,
                'question_id'     => $q->id,
                'selected_option' => $selected,
                'is_correct'      => $isCorrect,
            ]);

            if (!$selected)  $unanswered++;
            elseif ($isCorrect) $correct++;
            else $wrong++;
        }

        $total      = $questions->count();
        $score      = $correct;
        $pct        = $total > 0 ? round(($correct / $total) * 100, 2) : 0;
        $passed     = $pct >= $quiz->passing_score;
        $timeTaken  = $request->input('time_taken', 0);

        $attempt->update([
            'score'            => $score,
            'correct_answers'  => $correct,
            'wrong_answers'    => $wrong,
            'unanswered'       => $unanswered,
            'percentage'       => $pct,
            'passed'           => $passed,
            'status'           => $request->input('timed_out') ? 'timed_out' : 'completed',
            'submitted_at'     => now(),
            'time_taken_seconds' => $timeTaken,
        ]);

        return redirect()->route('quiz.result', [$quiz, $attempt]);
    }

    /* ──────────────────────────────────────────────────────────
     |  Result Page
     * ────────────────────────────────────────────────────────── */
    public function result(Quiz $quiz, QuizAttempt $attempt)
    {
        $attempt->load(['student', 'quiz.subject', 'answers.question']);
        return view('quiz.result', compact('quiz', 'attempt'));
    }
}
