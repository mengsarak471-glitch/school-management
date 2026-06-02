<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use Illuminate\Http\Request;

class ClassroomController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $classrooms = Classroom::withCount('students')->orderBy('grade')->orderBy('name')->get();
        return view('classrooms.index', compact('classrooms'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('classrooms.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'grade' => 'required|string|max:50',
            'description' => 'nullable|string',
            'capacity' => 'required|integer|min:1|max:100',
            'room_number' => 'nullable|string|max:50',
            'is_active' => 'boolean',
        ]);

        Classroom::create($request->all());

        return redirect()->route('classrooms.index')
            ->with('success', 'បន្ទប់រៀនត្រូវបានបង្កើតដោយជោគជ័យ។');
    }

    /**
     * Display the specified resource.
     */
    public function show(Classroom $classroom)
    {
        $classroom->load(['students' => function($query) {
            $query->orderBy('name');
        }]);
        
        return view('classrooms.show', compact('classroom'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Classroom $classroom)
    {
        return view('classrooms.edit', compact('classroom'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Classroom $classroom)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'grade' => 'required|string|max:50',
            'description' => 'nullable|string',
            'capacity' => 'required|integer|min:1|max:100',
            'room_number' => 'nullable|string|max:50',
            'is_active' => 'boolean',
        ]);

        $classroom->update($request->all());

        return redirect()->route('classrooms.index')
            ->with('success', 'បន្ទប់រៀនត្រូវបានកែប្រែដោយជោគជ័យ។');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Classroom $classroom)
    {
        // Check if classroom has students
        if ($classroom->students()->count() > 0) {
            return redirect()->route('classrooms.index')
                ->with('error', 'មិនអាចលុបបន្ទប់រៀនដែលមានសិស្សបានទេ។ សូមផ្ទេរសិស្សទៅបន្ទប់រៀនផ្សេងជាមុនសិន។');
        }

        $classroom->delete();

        return redirect()->route('classrooms.index')
            ->with('success', 'បន្ទប់រៀនត្រូវបានលុបដោយជោគជ័យ។');
    }
}