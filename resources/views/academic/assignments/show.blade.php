@extends('layouts.app')
@section('content')
<div class="container-fluid px-0">
    <div class="d-flex align-items-center gap-3 mb-4 flex-wrap">
        <a href="{{ route('assignments.index') }}" class="btn btn-sm btn-outline-secondary btn-back"><i class="bi bi-arrow-left"></i></a>
        <div class="flex-fill">
            <h4 class="mb-0 page-title">{{ $assignment->title }}</h4>
            <small class="text-muted">{{ $assignment->subject?->name }} · ថ្ងៃកំណត់: <span class="{{ $assignment->is_overdue?'text-danger fw-bold':'' }}">{{ $assignment->due_date?->format('d/m/Y') }}</span></small>
        </div>
        <a href="{{ route('assignments.edit', $assignment) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil me-1"></i>កែប្រែ</a>
    </div>

    {{-- Stats --}}
    <div class="row g-3 mb-4">
        @foreach([['label'=>'សិស្សសរុប','val'=>$stats['total'],'color'=>'primary'],
                  ['label'=>'បានដាក់','val'=>$stats['submitted'],'color'=>'success'],
                  ['label'=>'ដាក់យឺត','val'=>$stats['late'],'color'=>'warning'],
                  ['label'=>'មិនបានដាក់','val'=>$stats['missing'],'color'=>'danger'],
                  ['label'=>'មធ្យមពិន្ទុ','val'=>$stats['avg_marks'],'color'=>'info']] as $s)
        <div class="col-6 col-md"><div class="card stat-card {{ $s['color'] }} text-center"><div class="card-body py-3">
            <h3 class="mb-0 fw-bold text-{{ $s['color'] }}">{{ $s['val'] }}</h3>
            <small class="text-muted">{{ $s['label'] }}</small>
        </div></div></div>
        @endforeach
    </div>

    {{-- Submission Tracking --}}
    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
            <strong><i class="bi bi-list-check me-2"></i>ការតាមដាន</strong>
            <span class="badge bg-secondary">ពិន្ទុ: {{ $assignment->total_marks }}</span>
        </div>
        <form action="{{ route('assignments.submissions.save', $assignment) }}" method="POST">
            @csrf
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th><th>ឈ្មោះ</th>
                            <th style="width:160px;">ស្ថានភាព</th>
                            <th style="width:100px;">ពិន្ទុ</th>
                            <th style="width:80px;" class="text-center">Grade</th>
                            <th>មតិ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $i => $student)
                        @php $sub = $submissions->get($student->id); @endphp
                        <tr>
                            <td class="text-muted">{{ $i+1 }}</td>
                            <td>
                                <div class="fw-semibold" style="font-size:0.875rem;">{{ $student->name }}</div>
                                <small class="text-muted">{{ $student->student_id }}</small>
                                <input type="hidden" name="submissions[{{ $i }}][student_id]" value="{{ $student->id }}">
                            </td>
                            <td>
                                <select name="submissions[{{ $i }}][submission_status]" class="form-select form-select-sm">
                                    @foreach(['pending'=>'រង់ចាំ','submitted'=>'បានដាក់','late'=>'ដាក់យឺត','missing'=>'មិនបានដាក់'] as $val=>$lbl)
                                        <option value="{{ $val }}" {{ ($sub?->submission_status ?? 'pending')==$val?'selected':'' }}>{{ $lbl }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <input type="number" name="submissions[{{ $i }}][marks_obtained]"
                                       class="form-control form-control-sm"
                                       value="{{ $sub?->marks_obtained }}"
                                       min="0" max="{{ $assignment->total_marks }}" step="0.5"
                                       style="width:80px;">
                            </td>
                            <td class="text-center">
                                <span class="badge bg-{{ $sub?->grade ? ['A'=>'success','B+'=>'primary','B'=>'primary','C+'=>'warning','C'=>'warning','D'=>'secondary','F'=>'danger'][$sub->grade] ?? 'secondary' : 'secondary' }}">
                                    {{ $sub?->grade ?? '—' }}
                                </span>
                            </td>
                            <td>
                                <input type="text" name="submissions[{{ $i }}][feedback]"
                                       class="form-control form-control-sm"
                                       value="{{ $sub?->feedback }}" placeholder="មតិ...">
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer d-flex justify-content-end gap-2 py-3">
                <button type="submit" class="btn btn-success px-4">
                    <i class="bi bi-save me-2"></i>រក្សាទុក
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
