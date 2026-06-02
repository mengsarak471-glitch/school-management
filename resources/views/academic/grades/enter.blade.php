@extends('layouts.app')
@section('content')
<div class="container-fluid px-0">
    <div class="d-flex align-items-center gap-3 mb-4 flex-wrap">
        <a href="{{ route('grades.index') }}" class="btn btn-sm btn-outline-secondary btn-back"><i class="bi bi-arrow-left"></i></a>
        <div>
            <h4 class="mb-0 page-title"><i class="bi bi-award-fill me-2 text-success"></i>បញ្ចូលពិន្ទុ</h4>
            <small class="text-muted">ជ្រើសថ្នាក់ + មុខវិជ្ជា + ឆមាស</small>
        </div>
    </div>

    {{-- Filter --}}
    <div class="card mb-4">
        <div class="card-body py-3">
            <form method="GET" action="{{ route('grades.enter') }}" class="row g-2 align-items-end">
                <div class="col-12 col-md-3">
                    <label class="form-label fw-semibold mb-1">ថ្នាក់រៀន</label>
                    <select name="classroom_id" class="form-select" onchange="this.form.submit()">
                        <option value="">-- ជ្រើស --</option>
                        @foreach($classrooms as $cls)
                            <option value="{{ $cls->id }}" {{ $classroomId==$cls->id?'selected':'' }}>{{ $cls->grade }} - {{ $cls->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-3">
                    <label class="form-label fw-semibold mb-1">មុខវិជ្ជា</label>
                    <select name="subject_id" class="form-select" onchange="this.form.submit()">
                        <option value="">-- ជ្រើស --</option>
                        @foreach($subjects as $s)
                            <option value="{{ $s->id }}" {{ $subjectId==$s->id?'selected':'' }}>{{ $s->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-3">
                    <label class="form-label fw-semibold mb-1">ឆមាស</label>
                    <input type="text" name="period" class="form-control" value="{{ $period }}" placeholder="2025-S1">
                </div>
                <div class="col-12 col-md-3">
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-arrow-clockwise me-1"></i>Load</button>
                </div>
            </form>
        </div>
    </div>

    @if($students->count() > 0 && $subjectId && $classroomId)
    <form action="{{ route('grades.save') }}" method="POST">
        @csrf
        <input type="hidden" name="subject_id"   value="{{ $subjectId }}">
        <input type="hidden" name="classroom_id" value="{{ $classroomId }}">
        <input type="hidden" name="period"        value="{{ $period }}">

        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <strong><i class="bi bi-table me-2"></i>ពិន្ទុ — {{ $period }}</strong>
                <span class="badge bg-secondary">{{ $students->count() }} នាក់</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th><th>ឈ្មោះ</th>
                            <th style="width:120px;">ពិន្ទុ (0–100)</th>
                            <th style="width:80px;" class="text-center">Grade</th>
                            <th>កំណត់ចំណាំ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $i => $student)
                        @php $g = $existing->get($student->id); @endphp
                        <tr>
                            <td class="text-muted">{{ $i+1 }}</td>
                            <td>
                                <div class="fw-semibold" style="font-size:0.875rem;">{{ $student->name }}</div>
                                <small class="text-muted">{{ $student->student_id }}</small>
                                <input type="hidden" name="grades[{{ $i }}][student_id]" value="{{ $student->id }}">
                            </td>
                            <td>
                                <input type="number" name="grades[{{ $i }}][score]"
                                       class="form-control form-control-sm score-input"
                                       value="{{ $g?->score }}"
                                       min="0" max="100" step="0.5"
                                       style="width:90px;"
                                       oninput="updateGrade(this, '{{ $student->id }}')">
                            </td>
                            <td class="text-center">
                                @php
                                    $gc = $g?->grade ? ['A'=>'success','B+'=>'primary','B'=>'primary','C+'=>'warning','C'=>'warning','D'=>'secondary','F'=>'danger'][$g->grade] ?? 'secondary' : 'secondary';
                                @endphp
                                <span class="badge bg-{{ $gc }}" id="gb-{{ $student->id }}">
                                    {{ $g?->grade ?? '—' }}
                                </span>
                            </td>
                            <td>
                                <input type="text" name="grades[{{ $i }}][remarks]"
                                       class="form-control form-control-sm"
                                       value="{{ $g?->remarks }}" placeholder="កំណត់ចំណាំ...">
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer d-flex justify-content-between align-items-center py-3">
                <div class="d-flex gap-3 flex-wrap" style="font-size:0.8rem; color:var(--muted-color);">
                    @foreach(['A'=>'≥90','B+'=>'80-89','B'=>'70-79','C+'=>'65-69','C'=>'50-64','D'=>'40-49','F'=>'<40'] as $g => $r)
                        <span><span class="badge bg-{{ ['A'=>'success','B+'=>'primary','B'=>'primary','C+'=>'warning','C'=>'warning','D'=>'secondary','F'=>'danger'][$g] }}">{{ $g }}</span> {{ $r }}</span>
                    @endforeach
                </div>
                <button type="submit" class="btn btn-success px-4">
                    <i class="bi bi-save me-2"></i>រក្សាទុកពិន្ទុ
                </button>
            </div>
        </div>
    </form>
    @elseif($classroomId || $subjectId)
    <div class="card"><div class="card-body text-center py-4">
        <i class="bi bi-people empty-icon text-muted opacity-25 mb-2"></i>
        <p class="text-muted">{{ ($classroomId && $subjectId) ? 'មិនទាន់មានសិស្ស' : 'សូមជ្រើសថ្នាក់ និងមុខវិជ្ជា' }}</p>
    </div></div>
    @endif
</div>
@endsection
@push('scripts')
<script>
const gc = {A:'success','B+':'primary',B:'primary','C+':'warning',C:'warning',D:'secondary',F:'danger'};
function calcGrade(s){
    s=parseFloat(s);if(isNaN(s))return'—';
    if(s>=90)return'A';if(s>=80)return'B+';if(s>=70)return'B';
    if(s>=65)return'C+';if(s>=50)return'C';if(s>=40)return'D';return'F';
}
function updateGrade(input, sid){
    const g = calcGrade(input.value);
    const b = document.getElementById('gb-'+sid);
    b.textContent=g; b.className='badge bg-'+(gc[g]||'secondary');
}
document.querySelectorAll('.score-input').forEach(i=>{if(i.value)i.dispatchEvent(new Event('input'));});
</script>
@endpush
