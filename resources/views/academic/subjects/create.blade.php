@extends('layouts.app')
@section('content')
<div class="container-fluid px-0" style="max-width:700px;">
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('subjects.index') }}" class="btn btn-sm btn-outline-secondary btn-back"><i class="bi bi-arrow-left"></i></a>
        <h4 class="mb-0 page-title"><i class="bi bi-book-fill me-2 text-primary"></i>បន្ថែមមុខវិជ្ជា</h4>
    </div>

    <div class="card">
        <div class="card-header"><i class="bi bi-book me-2"></i>ព័ត៌មានមុខវិជ្ជា</div>
        <div class="card-body">
            <form action="{{ route('subjects.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">លេខកូដ <span class="text-danger">*</span></label>
                        <input type="text" name="code" class="form-control @error('code') is-invalid @enderror"
                               value="{{ old('code') }}" placeholder="MATH-01" required>
                        @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">ឈ្មោះជាខ្មែរ <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}" placeholder="គណិតវិទ្យា" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">ឈ្មោះជាអង់គ្លេស</label>
                        <input type="text" name="name_en" class="form-control"
                               value="{{ old('name_en') }}" placeholder="Mathematics">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">ថ្នាក់រៀន</label>
                        <select name="classroom_id" class="form-select">
                            <option value="">-- ថ្នាក់ទាំងអស់ --</option>
                            @foreach($classrooms as $cls)
                                <option value="{{ $cls->id }}" {{ old('classroom_id')==$cls->id?'selected':'' }}>
                                    {{ $cls->grade }} - {{ $cls->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">គ្រូបង្រៀន</label>
                        <select name="teacher_id" class="form-select">
                            <option value="">-- ជ្រើស --</option>
                            @foreach($teachers as $t)
                                <option value="{{ $t->id }}" {{ old('teacher_id')==$t->id?'selected':'' }}>{{ $t->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">ប្រភេទ <span class="text-danger">*</span></label>
                        <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                            <option value="core"     {{ old('type','core')=='core'     ?'selected':'' }}>មូលដ្ឋាន</option>
                            <option value="elective" {{ old('type')=='elective' ?'selected':'' }}>ជ្រើសរើស</option>
                            <option value="activity" {{ old('type')=='activity' ?'selected':'' }}>សកម្មភាព</option>
                        </select>
                        @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">ក្រេឌីត</label>
                        <input type="number" name="credits" class="form-control" value="{{ old('credits',1) }}" min="1" max="10">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">ពណ៌</label>
                        <input type="color" name="color" class="form-control form-control-color w-100"
                               value="{{ old('color','#667eea') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">ការពិពណ៌នា</label>
                        <textarea name="description" class="form-control" rows="3"
                                  placeholder="ពិពណ៌នាអំពីមុខវិជ្ជានេះ...">{{ old('description') }}</textarea>
                    </div>
                    <div class="col-12 d-flex justify-content-end gap-2 pt-2">
                        <a href="{{ route('subjects.index') }}" class="btn btn-outline-secondary px-4">បោះបង់</a>
                        <button type="submit" class="btn btn-primary px-5"><i class="bi bi-check me-1"></i>រក្សាទុក</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
