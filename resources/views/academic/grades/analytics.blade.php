@extends('layouts.app')
@section('content')
<div class="container-fluid px-0">
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h4 class="mb-0 page-title"><i class="bi bi-graph-up me-2 text-primary"></i>ការវិភាគ Academic</h4>
            <small class="text-muted">ស្ថិតិពិន្ទុ — {{ $periods[$period] ?? $period }}</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('grades.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-table me-1"></i>ពិន្ទុ</a>
            <a href="{{ route('grades.enter') }}"  class="btn btn-success btn-sm"><i class="bi bi-plus me-1"></i>បញ្ចូលពិន្ទុ</a>
        </div>
    </div>

    {{-- Filter --}}
    <div class="card mb-4">
        <div class="card-body py-3">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-6 col-md-3">
                    <select name="period" class="form-select form-select-sm" onchange="this.form.submit()">
                        @foreach($periods as $val=>$lbl)
                            <option value="{{ $val }}" {{ $period==$val?'selected':'' }}>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-3">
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

    <div class="row g-4">

        {{-- Subject Average --}}
        <div class="col-12 col-lg-7">
            <div class="card h-100">
                <div class="card-header"><i class="bi bi-bar-chart me-2"></i>មធ្យមភាគតាមមុខវិជ្ជា</div>
                <div class="card-body">
                    @forelse($subjectAvg as $row)
                    @php $pct = min(100, round($row->avg_score ?? 0)); $color = $pct>=80?'success':($pct>=50?'warning':'danger'); @endphp
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span style="font-size:0.875rem; font-weight:600;">{{ $row->subject?->name ?? 'Unknown' }}</span>
                            <span style="font-size:0.875rem;" class="text-{{ $color }}">{{ round($row->avg_score ?? 0, 1) }} / {{ $row->total }} នាក់</span>
                        </div>
                        <div class="progress" style="height:10px; border-radius:5px;">
                            <div class="progress-bar bg-{{ $color }}" style="width:{{ $pct }}%; border-radius:5px;"></div>
                        </div>
                    </div>
                    @empty
                    <p class="text-muted text-center py-3">មិនទាន់មានទិន្នន័យ</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Grade Distribution --}}
        <div class="col-12 col-lg-5">
            <div class="card h-100">
                <div class="card-header"><i class="bi bi-pie-chart me-2"></i>ការបែងចែក Grade</div>
                <div class="card-body">
                    @php
                        $gColors = ['A'=>'success','B+'=>'primary','B'=>'primary','C+'=>'warning','C'=>'warning','D'=>'secondary','F'=>'danger'];
                        $total = $gradeDistribution->sum('count');
                    @endphp
                    @forelse($gradeDistribution as $row)
                    @php $pct2 = $total > 0 ? round(($row->count/$total)*100) : 0; @endphp
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="badge bg-{{ $gColors[$row->grade] ?? 'secondary' }}" style="width:45px; font-size:0.9rem;">
                            {{ $row->grade ?? '—' }}
                        </span>
                        <div class="flex-fill">
                            <div class="progress" style="height:8px;">
                                <div class="progress-bar bg-{{ $gColors[$row->grade] ?? 'secondary' }}" style="width:{{ $pct2 }}%;"></div>
                            </div>
                        </div>
                        <span style="font-size:0.85rem; min-width:60px; text-align:right;">
                            {{ $row->count }} ({{ $pct2 }}%)
                        </span>
                    </div>
                    @empty
                    <p class="text-muted text-center py-3">មិនទាន់មានទិន្នន័យ</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Top Students --}}
        <div class="col-12 col-md-6">
            <div class="card">
                <div class="card-header"><i class="bi bi-trophy-fill text-warning me-2"></i>សិស្សពូកែ Top 10</div>
                <div class="card-body p-0">
                    @forelse($topStudents as $i => $row)
                    <div class="d-flex align-items-center gap-3 px-3 py-2 {{ $i < $topStudents->count()-1 ? 'border-bottom' : '' }}"
                         style="border-color:var(--border-color)!important;">
                        <div style="width:28px; height:28px; border-radius:50%; background:{{ ['#ffd700','#c0c0c0','#cd7f32'][$i] ?? 'var(--border-color)' }}; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:0.8rem; flex-shrink:0; color:{{ $i<3?'#333':'var(--text-color)' }};">
                            {{ $i+1 }}
                        </div>
                        <div class="flex-fill">
                            <div class="fw-semibold" style="font-size:0.875rem;">{{ $row->student?->name ?? '—' }}</div>
                            <small class="text-muted">{{ $row->student?->student_id }}</small>
                        </div>
                        <span class="badge bg-success">{{ round($row->avg_score, 1) }}%</span>
                    </div>
                    @empty
                    <div class="text-center py-4 text-muted">មិនទាន់មានទិន្នន័យ</div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Struggling Students --}}
        <div class="col-12 col-md-6">
            <div class="card">
                <div class="card-header"><i class="bi bi-exclamation-triangle-fill text-danger me-2"></i>ត្រូវការជំនួយ</div>
                <div class="card-body p-0">
                    @forelse($strugglingStudents as $i => $row)
                    <div class="d-flex align-items-center gap-3 px-3 py-2 {{ $i < $strugglingStudents->count()-1 ? 'border-bottom' : '' }}"
                         style="border-color:var(--border-color)!important;">
                        <div style="width:28px; height:28px; border-radius:50%; background:var(--border-color); display:flex; align-items:center; justify-content:center; font-weight:700; font-size:0.8rem; flex-shrink:0;">
                            {{ $i+1 }}
                        </div>
                        <div class="flex-fill">
                            <div class="fw-semibold" style="font-size:0.875rem;">{{ $row->student?->name ?? '—' }}</div>
                            <small class="text-muted">{{ $row->student?->student_id }}</small>
                        </div>
                        <span class="badge bg-danger">{{ round($row->avg_score, 1) }}%</span>
                    </div>
                    @empty
                    <div class="text-center py-4 text-muted">គ្មានសិស្សក្រោម 50%</div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
