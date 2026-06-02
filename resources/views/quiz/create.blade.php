@extends('layouts.app')
@push('styles')
<style>
    .quiz-create-section { background:#0F172A; min-height:100vh; padding:28px 0; }
    .quiz-form-card {
        background:#1E293B; border:1px solid #334155; border-radius:20px;
        padding:32px; color:#F8FAFC; max-width:720px; margin:0 auto;
    }
    .quiz-form-card .form-control, .quiz-form-card .form-select {
        background:#0F172A !important; border:1px solid #334155 !important;
        color:#F8FAFC !important; border-radius:10px; padding:12px 16px;
    }
    .quiz-form-card .form-control:focus, .quiz-form-card .form-select:focus {
        border-color:#6366F1 !important; box-shadow:0 0 0 3px rgba(99,102,241,0.2) !important;
    }
    .quiz-form-card .form-control::placeholder { color:#475569 !important; }
    .quiz-form-card label { color:#94A3B8; font-size:0.85rem; font-weight:600; margin-bottom:8px; }
    .quiz-form-card input[type="number"] { -moz-appearance:textfield; }
    .form-section-title {
        color:#6366F1; font-size:0.75rem; font-weight:700; letter-spacing:1px;
        text-transform:uppercase; margin-bottom:20px;
        padding-bottom:8px; border-bottom:1px solid #334155;
    }
    .btn-create-quiz {
        background:linear-gradient(135deg,#6366F1,#8B5CF6); color:white;
        border:none; border-radius:12px; padding:14px 32px;
        font-weight:700; font-size:1rem; width:100%;
        transition:all 0.2s; margin-top:8px;
    }
    .btn-create-quiz:hover {
        background:linear-gradient(135deg,#4F46E5,#7C3AED); color:white;
        transform:translateY(-1px); box-shadow:0 6px 20px rgba(99,102,241,0.4);
    }
    .form-check-input:checked { background-color:#6366F1; border-color:#6366F1; }
</style>
@endpush
@section('content')
<div class="quiz-create-section">
    <div class="container-fluid" style="max-width:1200px;">
        <div class="d-flex align-items-center gap-3 mb-4">
            <a href="{{ route('quiz.index') }}"
               style="background:#1E293B;border:1px solid #334155;color:#94A3B8;width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;text-decoration:none;">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h4 class="mb-0" style="color:#F8FAFC; font-weight:700;">
                    <i class="bi bi-plus-circle-fill me-2" style="color:#6366F1;"></i>បង្កើត Quiz ថ្មី
                </h4>
                <small style="color:#64748B;">បំពេញព័ត៌មាន Quiz</small>
            </div>
        </div>

        <div class="quiz-form-card">
            <form action="{{ route('quiz.store') }}" method="POST">
                @csrf

                <div class="form-section-title">📋 ព័ត៌មានទូទៅ</div>
                <div class="row g-3 mb-4">
                    <div class="col-12">
                        <label>ចំណងជើង Quiz *</label>
                        <input type="text" name="title" class="form-control"
                               value="{{ old('title') }}" placeholder="ឧ. គណិតវិទ្យាជ្រើសត្រូវ" required>
                        @error('title')<div style="color:#F87171;font-size:0.8rem;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label>មុខវិជ្ជា</label>
                        <select name="subject_id" class="form-select">
                            <option value="">-- ជ្រើស --</option>
                            @foreach($subjects as $s)
                                <option value="{{ $s->id }}" {{ old('subject_id')==$s->id?'selected':'' }}>{{ $s->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label>ថ្នាក់រៀន</label>
                        <select name="classroom_id" class="form-select">
                            <option value="">-- ជ្រើស --</option>
                            @foreach($classrooms as $cls)
                                <option value="{{ $cls->id }}" {{ old('classroom_id')==$cls->id?'selected':'' }}>
                                    {{ $cls->grade }} - {{ $cls->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label>ការពិពណ៌នា</label>
                        <textarea name="description" class="form-control" rows="2"
                                  placeholder="ពិពណ៌នាអំពី Quiz...">{{ old('description') }}</textarea>
                    </div>
                </div>

                <div class="form-section-title">⚙️ ការកំណត់</div>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label>ពេលវេលា (នាទី) *</label>
                        <input type="number" name="duration_minutes" class="form-control"
                               value="{{ old('duration_minutes',30) }}" min="1" max="180" required>
                    </div>
                    <div class="col-md-4">
                        <label>ពិន្ទុសរុប *</label>
                        <input type="number" name="total_marks" class="form-control"
                               value="{{ old('total_marks',100) }}" min="1" required>
                    </div>
                    <div class="col-md-4">
                        <label>ពិន្ទុឆ្លងកាត់ (%) *</label>
                        <input type="number" name="passing_score" class="form-control"
                               value="{{ old('passing_score',50) }}" min="0" max="100" step="5" required>
                    </div>
                    <div class="col-md-4">
                        <label>ថ្ងៃចាប់ផ្ដើម</label>
                        <input type="date" name="available_from" class="form-control" value="{{ old('available_from') }}">
                    </div>
                    <div class="col-md-4">
                        <label>ថ្ងៃបញ្ចប់</label>
                        <input type="date" name="available_until" class="form-control" value="{{ old('available_until') }}">
                    </div>
                    <div class="col-md-4">
                        <label>ស្ថានភាព</label>
                        <select name="status" class="form-select">
                            <option value="draft" {{ old('status','draft')=='draft'?'selected':'' }}>Draft</option>
                            <option value="active" {{ old('status')=='active'?'selected':'' }}>Active</option>
                            <option value="closed" {{ old('status')=='closed'?'selected':'' }}>Closed</option>
                        </select>
                    </div>

                    <div class="col-12 d-flex gap-4 flex-wrap pt-2">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="shuffle_questions" value="1"
                                   id="shuffle_q" {{ old('shuffle_questions')?'checked':'' }}>
                            <label class="form-check-label" for="shuffle_q" style="color:#94A3B8;">
                                Shuffle Questions
                            </label>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="show_result_immediately" value="1"
                                   id="show_res" {{ old('show_result_immediately',true)?'checked':'' }}>
                            <label class="form-check-label" for="show_res" style="color:#94A3B8;">
                                Show Result Immediately
                            </label>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-create-quiz">
                    <i class="bi bi-arrow-right-circle-fill me-2"></i>
                    បន្ទាប់: បន្ថែមមតិ
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
