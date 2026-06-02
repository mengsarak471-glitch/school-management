@extends('layouts.app')
@section('content')
<div class="container-fluid px-0" style="max-width:700px;">
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('exams.show', $exam) }}" class="btn btn-sm btn-outline-secondary btn-back"><i class="bi bi-arrow-left"></i></a>
        <h4 class="mb-0 page-title"><i class="bi bi-pencil me-2 text-warning"></i>កែប្រែការប្រឡង</h4>
    </div>
    <div class="card">
        <div class="card-header">{{ $exam->title }}</div>
        <div class="card-body">
            <form action="{{ route('exams.update', $exam) }}" method="POST">
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold">ចំណងជើង <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" value="{{ old('title',$exam->title) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">មុខវិជ្ជា</label>
                        <select name="subject_id" class="form-select" required>
                            @foreach($subjects as $s)
                                <option value="{{ $s->id }}" {{ old('subject_id',$exam->subject_id)==$s->id?'selected':'' }}>{{ $s->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">ថ្នាក់រៀន</label>
                        <select name="classroom_id" class="form-select" required>
                            @foreach($classrooms as $cls)
                                <option value="{{ $cls->id }}" {{ old('classroom_id',$exam->classroom_id)==$cls->id?'selected':'' }}>
                                    {{ $cls->grade }} - {{ $cls->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">ប្រភេទ</label>
                        <select name="type" class="form-select">
                            @foreach(['quiz'=>'តេស្ត','midterm'=>'វគ្គកណ្ដាល','final'=>'ចុងឆមាស','assignment'=>'លំហាត់','practical'=>'អនុវត្ត'] as $val => $lbl)
                                <option value="{{ $val }}" {{ old('type',$exam->type)==$val?'selected':'' }}>{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">ថ្ងៃប្រឡង</label>
                        <input type="date" name="exam_date" class="form-control" value="{{ old('exam_date',$exam->exam_date?->format('Y-m-d')) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">ស្ថានភាព</label>
                        <select name="status" class="form-select">
                            @foreach(['scheduled'=>'រង់ចាំ','ongoing'=>'កំពុង','completed'=>'រួចរាល់','cancelled'=>'បោះបង់'] as $val => $lbl)
                                <option value="{{ $val }}" {{ old('status',$exam->status)==$val?'selected':'' }}>{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">ពិន្ទុសរុប</label>
                        <input type="number" name="total_marks" class="form-control" value="{{ old('total_marks',$exam->total_marks) }}" min="1" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">ពិន្ទុឆ្លងកាត់</label>
                        <input type="number" name="passing_marks" class="form-control" value="{{ old('passing_marks',$exam->passing_marks) }}" min="0" required>
                    </div>
                    <div class="col-12 d-flex justify-content-end gap-2 pt-2">
                        <a href="{{ route('exams.show', $exam) }}" class="btn btn-outline-secondary px-4">បោះបង់</a>
                        <button type="submit" class="btn btn-warning px-5"><i class="bi bi-check me-1"></i>រក្សាទុក</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
