@extends('layouts.app')
@section('content')
<div class="container-fluid px-0">
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h4 class="mb-0 page-title"><i class="bi bi-award-fill me-2 text-success"></i>របាយការណ៍ពិន្ទុ</h4>
            <small class="text-muted">ពិន្ទុសំណើរគ្រប់មុខវិជ្ជា</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('grades.enter') }}" class="btn btn-success btn-sm"><i class="bi bi-plus me-1"></i>បញ្ចូលពិន្ទុ</a>
            <a href="{{ route('grades.analytics') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-graph-up me-1"></i>ការវិភាគ</a>
        </div>
    </div>

    {{-- Filter --}}
    <div class="card mb-4">
        <div class="card-body py-3">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-6 col-md-3">
                    <label class="form-label fw-semibold mb-1">ឆមាស</label>
                    <select name="period" class="form-select form-select-sm" onchange="this.form.submit()">
                        @foreach($periods as $val=>$lbl)
                            <option value="{{ $val }}" {{ $period==$val?'selected':'' }}>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label fw-semibold mb-1">ថ្នាក់</label>
                    <select name="classroom_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">-- ថ្នាក់ទាំងអស់ --</option>
                        @foreach($classrooms as $cls)
                            <option value="{{ $cls->id }}" {{ $classroomId==$cls->id?'selected':'' }}>{{ $cls->grade }} - {{ $cls->name }}</option>
                        @endforeach
                    </select>
                </div>
            </form>
        </div>
    </div>

    @if($students->count() > 0)
    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
            <strong><i class="bi bi-table me-2"></i>ពិន្ទុ — {{ $periods[$period] ?? $period }}</strong>
            <span class="badge bg-secondary">{{ $students->count() }} នាក់</span>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-sm mb-0" style="min-width:600px;">
                <thead>
                    <tr>
                        <th class="sticky-col" style="min-width:150px;">សិស្ស</th>
                        @foreach($subjects as $sub)
                            <th class="text-center" style="min-width:90px; font-size:0.78rem;">
                                <div>{{ $sub->name }}</div>
                                <div style="font-size:0.7rem; color:var(--muted-color);">{{ $sub->credits }}ក្រ</div>
                            </th>
                        @endforeach
                        <th class="text-center" style="min-width:80px;">GPA</th>
                        <th class="text-center" style="min-width:70px;">Grade</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $student)
                    @php
                        $scores = [];
                        foreach($subjects as $sub) {
                            $g = $pivot[$student->id][$sub->id] ?? null;
                            if($g && $g->score !== null) $scores[] = $g->score;
                        }
                        $gpa = count($scores) > 0 ? round(array_sum($scores)/count($scores), 1) : null;
                        $overallGrade = $gpa !== null ? \App\Models\Grade::letterGrade($gpa) : null;
                        $gc = ['A'=>'success','B+'=>'primary','B'=>'primary','C+'=>'warning','C'=>'warning','D'=>'secondary','F'=>'danger'];
                    @endphp
                    <tr>
                        <td class="sticky-col">
                            <div class="fw-semibold" style="font-size:0.82rem;">{{ $student->name }}</div>
                            <small class="text-muted">{{ $student->student_id }}</small>
                        </td>
                        @foreach($subjects as $sub)
                        @php $g = $pivot[$student->id][$sub->id] ?? null; @endphp
                        <td class="text-center p-1">
                            @if($g && $g->score !== null)
                                <div class="fw-semibold" style="font-size:0.85rem;">{{ $g->score }}</div>
                                <span class="badge bg-{{ $gc[$g->grade] ?? 'secondary' }}" style="font-size:0.68rem;">{{ $g->grade }}</span>
                            @else
                                <span class="text-muted" style="font-size:0.8rem;">—</span>
                            @endif
                        </td>
                        @endforeach
                        <td class="text-center fw-bold {{ $gpa >= 80 ? 'text-success' : ($gpa >= 50 ? 'text-warning' : 'text-danger') }}" style="font-size:0.9rem;">
                            {{ $gpa ?? '—' }}
                        </td>
                        <td class="text-center">
                            @if($overallGrade)
                                <span class="badge bg-{{ $gc[$overallGrade] ?? 'secondary' }}">{{ $overallGrade }}</span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @else
    <div class="card"><div class="card-body text-center py-5">
        <i class="bi bi-award empty-icon text-muted opacity-25 mb-3"></i>
        <h5 class="text-muted">មិនទាន់មានទិន្នន័យពិន្ទុ</h5>
        <a href="{{ route('grades.enter') }}" class="btn btn-success mt-2"><i class="bi bi-plus me-1"></i>បញ្ចូលពិន្ទុ</a>
    </div></div>
    @endif
</div>
@endsection
@push('styles')
<style>
    .sticky-col { position:sticky; left:0; background:var(--card-bg); z-index:2; border-right:2px solid var(--border-color)!important; }
</style>
@endpush
