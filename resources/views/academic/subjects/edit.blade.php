@extends('layouts.app')
@section('content')
<div class="container-fluid px-0" style="max-width:700px;">
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('subjects.index') }}" class="btn btn-sm btn-outline-secondary btn-back"><i class="bi bi-arrow-left"></i></a>
        <h4 class="mb-0 page-title"><i class="bi bi-pencil me-2 text-warning"></i>កែប្រែមុខវិជ្ជា</h4>
    </div>
    <div class="card">
        <div class="card-header"><i class="bi bi-book me-2"></i>{{ $subject->name }}</div>
        <div class="card-body">
            <form action="{{ route('subjects.update', $subject) }}" method="POST">
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">លេខកូដ <span class="text-danger">*</span></label>
                        <input type="text" name="code" class="form-control @error('code') is-invalid @enderror"
                               value="{{ old('code',$subject->code) }}" required>
                        @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">ឈ្មោះជាខ្មែរ <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name',$subject->name) }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">ឈ្មោះជាអង់គ្លេស</label>
                        <input type="text" name="name_en" class="form-control" value="{{ old('name_en',$subject->name_en) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">ថ្នាក់រៀន</label>
                        <select name="classroom_id" class="form-select">
                            <option value="">-- ថ្នាក់ទាំងអស់ --</option>
                            @foreach($classrooms as $cls)
                                <option value="{{ $cls->id }}" {{ old('classroom_id',$subject->classroom_id)==$cls->id?'selected':'' }}>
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
                                <option value="{{ $t->id }}" {{ old('teacher_id',$subject->teacher_id)==$t->id?'selected':'' }}>{{ $t->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">ប្រភេទ</label>
                        <select name="type" class="form-select">
                            <option value="core"     {{ old('type',$subject->type)=='core'     ?'selected':'' }}>មូលដ្ឋាន</option>
                            <option value="elective" {{ old('type',$subject->type)=='elective' ?'selected':'' }}>ជ្រើស</option>
                            <option value="activity" {{ old('type',$subject->type)=='activity' ?'selected':'' }}>សកម្មភាព</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">ក្រេឌីត</label>
                        <input type="number" name="credits" class="form-control" value="{{ old('credits',$subject->credits) }}" min="1" max="10">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">ពណ៌</label>
                        <input type="color" name="color" class="form-control form-control-color w-100" value="{{ old('color',$subject->color) }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">ការពិពណ៌នា</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description',$subject->description) }}</textarea>
                    </div>
                    <div class="col-12 d-flex justify-content-end gap-2 pt-2">
                        <a href="{{ route('subjects.index') }}" class="btn btn-outline-secondary px-4">បោះបង់</a>
                        <button type="submit" class="btn btn-warning px-5"><i class="bi bi-check me-1"></i>រក្សាទុក</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
