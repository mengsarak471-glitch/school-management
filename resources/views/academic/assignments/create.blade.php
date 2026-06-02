@extends('layouts.app')
@section('content')
<div class="container-fluid px-0" style="max-width:700px;">
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('assignments.index') }}" class="btn btn-sm btn-outline-secondary btn-back"><i class="bi bi-arrow-left"></i></a>
        <h4 class="mb-0 page-title"><i class="bi bi-journal-plus me-2 text-info"></i>បន្ថែមផ្ទះការ</h4>
    </div>
    <div class="card">
        <div class="card-header"><i class="bi bi-journal me-2"></i>ព័ត៌មានផ្ទះការ</div>
        <div class="card-body">
            <form action="{{ route('assignments.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold">ចំណងជើងផ្ទះការ <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title') }}" placeholder="ឧ. លំហាត់ស្ទង់មតិ" required>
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
                        <label class="form-label fw-semibold">ថ្ងៃផ្ដល់ <span class="text-danger">*</span></label>
                        <input type="date" name="assigned_date" class="form-control @error('assigned_date') is-invalid @enderror"
                               value="{{ old('assigned_date', date('Y-m-d')) }}" required>
                        @error('assigned_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">ថ្ងៃកំណត់ <span class="text-danger">*</span></label>
                        <input type="date" name="due_date" class="form-control @error('due_date') is-invalid @enderror"
                               value="{{ old('due_date') }}" required>
                        @error('due_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">ពិន្ទុសរុប <span class="text-danger">*</span></label>
                        <input type="number" name="total_marks" class="form-control @error('total_marks') is-invalid @enderror"
                               value="{{ old('total_marks', 10) }}" min="1" required>
                        @error('total_marks')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">ការពិពណ៌នា</label>
                        <textarea name="description" class="form-control" rows="3"
                                  placeholder="លម្អិតអំពីផ្ទះការ...">{{ old('description') }}</textarea>
                    </div>
                    <div class="col-12 d-flex justify-content-end gap-2 pt-2">
                        <a href="{{ route('assignments.index') }}" class="btn btn-outline-secondary px-4">បោះបង់</a>
                        <button type="submit" class="btn btn-primary px-5"><i class="bi bi-check me-1"></i>រក្សាទុក</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
