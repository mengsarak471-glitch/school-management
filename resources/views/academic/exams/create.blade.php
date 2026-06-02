@extends('layouts.app')
@section('content')
<div class="container-fluid px-0" style="max-width:700px;">
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('exams.index') }}" class="btn btn-sm btn-outline-secondary btn-back"><i class="bi bi-arrow-left"></i></a>
        <h4 class="mb-0 page-title"><i class="bi bi-pencil-square me-2 text-warning"></i>បង្កើតការប្រឡង</h4>
    </div>
    <div class="card">
        <div class="card-header"><i class="bi bi-pencil-square me-2"></i>ព័ត៌មានការប្រឡង</div>
        <div class="card-body">
            <form action="{{ route('exams.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold">ចំណងជើងការប្រឡង <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title') }}" placeholder="ឧ. តេស្តមេរៀនទី១" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">មុខវិជ្ជា <span class="text-danger">*</span></label>
                        <select name="subject_id" class="form-select @error('subject_id') is-invalid @enderror" required>
                            <option value="">-- ជ្រើស --</option>
                            @foreach($subjects as $s)
                                <option value="{{ $s->id }}" {{ old('subject_id')==$s->id?'selected':'' }}>{{ $s->name }}</option>
                            @endforeach
                        </select>
                        @error('subject_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">ថ្នាក់រៀន <span class="text-danger">*</span></label>
                        <select name="classroom_id" class="form-select @error('classroom_id') is-invalid @enderror" required>
                            <option value="">-- ជ្រើស --</option>
                            @foreach($classrooms as $cls)
                                <option value="{{ $cls->id }}" {{ old('classroom_id')==$cls->id?'selected':'' }}>
                                    {{ $cls->grade }} - {{ $cls->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('classroom_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">ប្រភេទ</label>
                        <select name="type" class="form-select">
                            <option value="quiz"       {{ old('type','quiz')=='quiz'       ?'selected':'' }}>តេស្ត (Quiz)</option>
                            <option value="midterm"    {{ old('type')=='midterm'    ?'selected':'' }}>វគ្គកណ្ដាល</option>
                            <option value="final"      {{ old('type')=='final'      ?'selected':'' }}>ចុងឆមាស</option>
                            <option value="assignment" {{ old('type')=='assignment' ?'selected':'' }}>លំហាត់</option>
                            <option value="practical"  {{ old('type')=='practical'  ?'selected':'' }}>អនុវត្ត</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">ថ្ងៃប្រឡង <span class="text-danger">*</span></label>
                        <input type="date" name="exam_date" class="form-control @error('exam_date') is-invalid @enderror"
                               value="{{ old('exam_date', date('Y-m-d')) }}" required>
                        @error('exam_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">ម៉ោងចាប់ផ្ដើម</label>
                        <input type="time" name="start_time" class="form-control" value="{{ old('start_time') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">ម៉ោងបញ្ចប់</label>
                        <input type="time" name="end_time" class="form-control" value="{{ old('end_time') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">ពិន្ទុសរុប <span class="text-danger">*</span></label>
                        <input type="number" name="total_marks" class="form-control @error('total_marks') is-invalid @enderror"
                               value="{{ old('total_marks', 100) }}" min="1" required>
                        @error('total_marks')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">ពិន្ទុឆ្លងកាត់ <span class="text-danger">*</span></label>
                        <input type="number" name="passing_marks" class="form-control @error('passing_marks') is-invalid @enderror"
                               value="{{ old('passing_marks', 50) }}" min="0" required>
                        @error('passing_marks')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">ការពិពណ៌នា</label>
                        <textarea name="description" class="form-control" rows="2">{{ old('description') }}</textarea>
                    </div>
                    <div class="col-12 d-flex justify-content-end gap-2 pt-2">
                        <a href="{{ route('exams.index') }}" class="btn btn-outline-secondary px-4">បោះបង់</a>
                        <button type="submit" class="btn btn-primary px-5"><i class="bi bi-check me-1"></i>រក្សាទុក</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
