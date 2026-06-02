<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\Classroom;
use App\Models\User;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Subject::with(['classroom', 'teacher'])
            ->withCount(['exams', 'assignments']);

        if ($request->filled('classroom_id')) {
            $query->where('classroom_id', $request->classroom_id);
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('search')) {
            $query->where(fn($q) => $q->where('name', 'like', '%'.$request->search.'%')
                ->orWhere('code', 'like', '%'.$request->search.'%'));
        }

        $subjects   = $query->orderBy('name')->paginate(15)->withQueryString();
        $classrooms = Classroom::active()->orderBy('grade')->get();

        return view('academic.subjects.index', compact('subjects', 'classrooms'));
    }

    public function create()
    {
        $classrooms = Classroom::active()->orderBy('grade')->get();
        $teachers   = User::where('role', '!=', 'parent')->orderBy('name')->get();
        return view('academic.subjects.create', compact('classrooms', 'teachers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'code'         => 'required|unique:subjects,code',
            'name'         => 'required|string|max:255',
            'name_en'      => 'nullable|string|max:255',
            'classroom_id' => 'nullable|exists:classrooms,id',
            'teacher_id'   => 'nullable|exists:users,id',
            'credits'      => 'required|integer|min:1|max:10',
            'type'         => 'required|in:core,elective,activity',
            'description'  => 'nullable|string',
            'color'        => 'nullable|string|max:7',
        ]);

        Subject::create($request->all());
        return redirect()->route('subjects.index')
            ->with('success', 'មុខវិជ្ជាត្រូវបានបង្កើតដោយជោគជ័យ!');
    }

    public function show(Subject $subject)
    {
        $subject->load(['classroom', 'teacher', 'exams' => fn($q) => $q->latest('exam_date')->take(5),
                         'assignments' => fn($q) => $q->latest('due_date')->take(5)]);

        $recentGrades = \App\Models\Grade::where('subject_id', $subject->id)
            ->with('student')
            ->latest()
            ->take(10)
            ->get();

        $avgScore = \App\Models\Grade::where('subject_id', $subject->id)->avg('score');

        return view('academic.subjects.show', compact('subject', 'recentGrades', 'avgScore'));
    }

    public function edit(Subject $subject)
    {
        $classrooms = Classroom::active()->orderBy('grade')->get();
        $teachers   = User::where('role', '!=', 'parent')->orderBy('name')->get();
        return view('academic.subjects.edit', compact('subject', 'classrooms', 'teachers'));
    }

    public function update(Request $request, Subject $subject)
    {
        $request->validate([
            'code'         => 'required|unique:subjects,code,'.$subject->id,
            'name'         => 'required|string|max:255',
            'name_en'      => 'nullable|string|max:255',
            'classroom_id' => 'nullable|exists:classrooms,id',
            'teacher_id'   => 'nullable|exists:users,id',
            'credits'      => 'required|integer|min:1|max:10',
            'type'         => 'required|in:core,elective,activity',
            'color'        => 'nullable|string|max:7',
        ]);

        $subject->update($request->all());
        return redirect()->route('subjects.index')
            ->with('success', 'មុខវិជ្ជាត្រូវបានកែប្រែដោយជោគជ័យ!');
    }

    public function destroy(Subject $subject)
    {
        $subject->delete();
        return redirect()->route('subjects.index')
            ->with('success', 'មុខវិជ្ជាត្រូវបានលុបដោយជោគជ័យ!');
    }
}
