@extends('layouts.app')
@section('content')
<div class="container-fluid px-0">
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h4 class="mb-0 page-title"><i class="bi bi-pencil-square me-2 text-warning"></i>ការប្រឡង</h4>
            <small class="text-muted">គ្រប់គ្រងការប្រឡង និងតេស្ត</small>
        </div>
        <a href="{{ route('exams.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>បង្កើតការប្រឡង
        </a>
    </div>

    {{-- Filters --}}
    <div class="card mb-4">
        <div class="card-body py-3">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-6 col-md-3">
                    <select name="classroom_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">-- ថ្នាក់ --</option>
                        @foreach($classrooms as $cls)
                            <option value="{{ $cls->id }}" {{ request('classroom_id')==$cls->id?'selected':'' }}>
                                {{ $cls->grade }} - {{ $cls->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <select name="subject_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">-- មុខវិជ្ជា --</option>
                        @foreach($subjects as $sub)
                            <option value="{{ $sub->id }}" {{ request('subject_id')==$sub->id?'selected':'' }}>{{ $sub->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <select name="type" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">-- ប្រភេទ --</option>
                        <option value="quiz"       {{ request('type')=='quiz'       ?'selected':'' }}>តេស្ត</option>
                        <option value="midterm"    {{ request('type')=='midterm'    ?'selected':'' }}>វគ្គកណ្ដាល</option>
                        <option value="final"      {{ request('type')=='final'      ?'selected':'' }}>ចុងឆមាស</option>
                        <option value="practical"  {{ request('type')=='practical'  ?'selected':'' }}>អនុវត្ត</option>
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">-- ស្ថានភាព --</option>
                        <option value="scheduled"  {{ request('status')=='scheduled'  ?'selected':'' }}>រង់ចាំ</option>
                        <option value="completed"  {{ request('status')=='completed'  ?'selected':'' }}>រួចរាល់</option>
                    </select>
                </div>
                <div class="col-12 col-md-2">
                    <a href="{{ route('exams.index') }}" class="btn btn-sm btn-outline-secondary w-100">Reset</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Table --}}
    @if($exams->count() > 0)
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>ការប្រឡង</th>
                        <th>ប្រភេទ</th>
                        <th>មុខវិជ្ជា</th>
                        <th>ថ្នាក់</th>
                        <th>ថ្ងៃប្រឡង</th>
                        <th class="text-center">ពិន្ទុ</th>
                        <th class="text-center">ស្ថានភាព</th>
                        <th class="text-center">សកម្មភាព</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($exams as $exam)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $exam->title }}</div>
                            <small class="text-muted">{{ $exam->results_count }} ករណី</small>
                        </td>
                        <td>
                            <span class="badge bg-{{ $exam->type_color }} bg-opacity-15 text-{{ $exam->type_color }}" style="font-size:0.75rem;">
                                {{ $exam->type_label }}
                            </span>
                        </td>
                        <td style="font-size:0.875rem;">{{ $exam->subject?->name ?? '—' }}</td>
                        <td style="font-size:0.875rem;">{{ $exam->classroom?->grade ?? '—' }}</td>
                        <td style="font-size:0.875rem;">{{ $exam->exam_date?->format('d/m/Y') }}</td>
                        <td class="text-center" style="font-size:0.875rem;">{{ $exam->total_marks }}</td>
                        <td class="text-center">
                            @php
                                $sColors = ['scheduled'=>'secondary','ongoing'=>'warning','completed'=>'success','cancelled'=>'danger'];
                                $sLabels = ['scheduled'=>'រង់ចាំ','ongoing'=>'កំពុងដំណើរ','completed'=>'រួចរាល់','cancelled'=>'បោះបង់'];
                            @endphp
                            <span class="badge bg-{{ $sColors[$exam->status] ?? 'secondary' }}">
                                {{ $sLabels[$exam->status] ?? $exam->status }}
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('exams.show', $exam) }}" class="btn btn-outline-primary" title="មើល/ពិន្ទុ">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('exams.edit', $exam) }}" class="btn btn-outline-warning" title="កែប្រែ">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('exams.destroy', $exam) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger" title="លុប"
                                            onclick="return confirm('លុបការប្រឡងនេះ?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($exams->hasPages())
        <div class="card-footer">{{ $exams->links() }}</div>
        @endif
    </div>
    @else
    <div class="card"><div class="card-body text-center py-5">
        <i class="bi bi-pencil-square empty-icon text-muted opacity-25 mb-3"></i>
        <h5 class="text-muted">មិនទាន់មានការប្រឡង</h5>
        <a href="{{ route('exams.create') }}" class="btn btn-primary mt-2"><i class="bi bi-plus me-1"></i>បង្កើតការប្រឡង</a>
    </div></div>
    @endif
</div>
@endsection
