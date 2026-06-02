<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Classroom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Student::with('classroom');

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('student_id', 'like', '%' . $request->search . '%');
        }

        // Classroom filter
        if ($request->has('classroom_id') && $request->classroom_id != '') {
            $query->where('classroom_id', $request->classroom_id);
        }

        $students = $query->orderBy('name')->paginate(10);
        $classrooms = Classroom::active()->orderBy('grade')->orderBy('name')->get();

        return view('students.index', compact('students', 'classrooms'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $classrooms = Classroom::active()->orderBy('grade')->orderBy('name')->get();
        $selectedClassroom = $request->get('classroom_id');
        
        return view('students.create', compact('classrooms', 'selectedClassroom'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id'       => 'required|unique:students,student_id',
            'name'             => 'required|string|max:255',
            'gender'           => 'required|in:Male,Female,Other',
            'dob'              => 'required|date|before:today',
            'phone'            => 'required|string|max:20',
            'email'            => 'nullable|email|max:255',
            'address'          => 'required|string',
            'classroom_id'     => 'required|exists:classrooms,id',
            'status'           => 'required|in:Active,Inactive,Graduated,Transferred',
            'admission_date'   => 'nullable|date',
            'blood_group'      => 'nullable|string|max:10',
            'photo'            => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:3072',
            // Parent fields
            'father_name'      => 'nullable|string|max:255',
            'father_phone'     => 'nullable|string|max:20',
            'mother_name'      => 'nullable|string|max:255',
            'mother_phone'     => 'nullable|string|max:20',
            'guardian_name'    => 'nullable|string|max:255',
            'guardian_phone'   => 'nullable|string|max:20',
            'guardian_relation'=> 'nullable|string|max:100',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('students', 'public');
        }

        // Create parent info if any parent field is filled
        $parentFields = ['father_name','father_phone','mother_name','mother_phone',
                         'guardian_name','guardian_phone','guardian_relation'];
        $parentData   = array_filter($request->only($parentFields));

        if (!empty($parentData)) {
            $parent = \App\Models\ParentInfo::create($parentData);
            $validated['parent_id'] = $parent->id;
        }

        // Remove parent fields before creating student
        foreach ($parentFields as $f) unset($validated[$f]);

        Student::create($validated);

        return redirect()->route('students.index')
            ->with('success', 'សិស្សត្រូវបានបន្ថែមដោយជោគជ័យ!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        $student->load(['classroom', 'parent']);

        $attendances = $student->attendances()
            ->orderBy('attendance_date', 'desc')
            ->paginate(15);

        $attendancePercentage = $student->getAttendancePercentage();

        return view('students.show', compact('student', 'attendances', 'attendancePercentage'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        $classrooms = Classroom::active()->orderBy('grade')->orderBy('name')->get();
        return view('students.edit', compact('student', 'classrooms'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'student_id'       => 'required|unique:students,student_id,'.$student->id,
            'name'             => 'required|string|max:255',
            'gender'           => 'required|in:Male,Female,Other',
            'dob'              => 'required|date|before:today',
            'phone'            => 'required|string|max:20',
            'email'            => 'nullable|email|max:255',
            'address'          => 'required|string',
            'classroom_id'     => 'required|exists:classrooms,id',
            'status'           => 'required|in:Active,Inactive,Graduated,Transferred',
            'admission_date'   => 'nullable|date',
            'blood_group'      => 'nullable|string|max:10',
            'photo'            => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:3072',
            'father_name'      => 'nullable|string|max:255',
            'father_phone'     => 'nullable|string|max:20',
            'mother_name'      => 'nullable|string|max:255',
            'mother_phone'     => 'nullable|string|max:20',
            'guardian_name'    => 'nullable|string|max:255',
            'guardian_phone'   => 'nullable|string|max:20',
            'guardian_relation'=> 'nullable|string|max:100',
        ]);

        if ($request->hasFile('photo')) {
            if ($student->photo) Storage::disk('public')->delete($student->photo);
            $validated['photo'] = $request->file('photo')->store('students', 'public');
        }

        // Update or create parent info
        $parentFields = ['father_name','father_phone','mother_name','mother_phone',
                         'guardian_name','guardian_phone','guardian_relation'];
        $parentData   = $request->only($parentFields);

        if (array_filter($parentData)) {
            if ($student->parent_id) {
                $student->parent->update($parentData);
            } else {
                $parent = \App\Models\ParentInfo::create($parentData);
                $validated['parent_id'] = $parent->id;
            }
        }

        foreach ($parentFields as $f) unset($validated[$f]);

        $student->update($validated);

        return redirect()->route('students.index')
            ->with('success', 'ព័ត៌មានសិស្សត្រូវបានកែប្រែដោយជោគជ័យ!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        // Delete photo if exists
        if ($student->photo) {
            Storage::disk('public')->delete($student->photo);
        }

        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'សិស្សត្រូវបានលុបដោយជោគជ័យ។');
    }
}
