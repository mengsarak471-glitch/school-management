@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">

    {{-- ===== PAGE HEADER ===== --}}
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h4 class="mb-0 page-title">
                <i class="bi bi-calendar-check me-2 text-primary"></i>កត់វត្តមានប្រចាំថ្ងៃ
            </h4>
            <small class="text-muted">ជ្រើសថ្ងៃ → ជ្រើសថ្នាក់ → Tick → Save</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('attendance.monthly', ['month' => date('n'), 'year' => date('Y'), 'classroom_id' => $classroomId]) }}"
               class="btn btn-sm btn-outline-primary">
                <i class="bi bi-calendar3 me-1"></i>មើលប្រចាំខែ
            </a>
            <a href="{{ route('attendance.history') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-clock-history me-1"></i>ប្រវត្តិ
            </a>
        </div>
    </div>

    {{-- ===== FILTER BAR ===== --}}
    <div class="card mb-4">
        <div class="card-body py-3">
            <form method="GET" action="{{ route('attendance.index') }}" id="filterForm">
                <div class="row g-3 align-items-end">
                    <div class="col-12 col-md-4">
                        <label class="form-label fw-semibold mb-1">
                            <i class="bi bi-calendar-date me-1 text-primary"></i>ថ្ងៃខែឆ្នាំ
                        </label>
                        <input type="date" name="date" id="datePicker"
                               class="form-control"
                               value="{{ $date }}"
                               max="{{ today()->format('Y-m-d') }}"
                               onchange="this.form.submit()">
                    </div>
                    <div class="col-12 col-md-5">
                        <label class="form-label fw-semibold mb-1">
                            <i class="bi bi-door-open me-1 text-success"></i>ថ្នាក់រៀន
                        </label>
                        <select name="classroom_id" class="form-select" onchange="this.form.submit()">
                            <option value="">-- សិស្សទាំងអស់ --</option>
                            @foreach($classrooms as $cls)
                                <option value="{{ $cls->id }}"
                                    {{ $classroomId == $cls->id ? 'selected' : '' }}>
                                    {{ $cls->grade }} - {{ $cls->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-3">
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-success flex-fill" onclick="tickAll('Present')">
                                <i class="bi bi-check-all me-1"></i>Present ទាំងអស់
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- ===== SUMMARY CARDS ===== --}}
    @if($students->count() > 0)
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card stat-card success text-center py-3">
                <div class="card-body py-2">
                    <div class="stat-icon text-success mb-1"><i class="bi bi-check-circle-fill"></i></div>
                    <h3 class="mb-0 fw-bold text-success" id="count-present">{{ $summary['present'] }}</h3>
                    <small class="text-muted">Present</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card danger text-center py-3">
                <div class="card-body py-2">
                    <div class="stat-icon text-danger mb-1"><i class="bi bi-x-circle-fill"></i></div>
                    <h3 class="mb-0 fw-bold text-danger" id="count-absent">{{ $summary['absent'] }}</h3>
                    <small class="text-muted">Absent</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card warning text-center py-3">
                <div class="card-body py-2">
                    <div class="stat-icon text-warning mb-1"><i class="bi bi-clock-fill"></i></div>
                    <h3 class="mb-0 fw-bold text-warning" id="count-late">{{ $summary['late'] }}</h3>
                    <small class="text-muted">Late</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card primary text-center py-3">
                <div class="card-body py-2">
                    <div class="stat-icon text-primary mb-1"><i class="bi bi-people-fill"></i></div>
                    <h3 class="mb-0 fw-bold text-primary">{{ $summary['total'] }}</h3>
                    <small class="text-muted">សរុប</small>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- ===== ATTENDANCE FORM ===== --}}
    @if($students->count() > 0)
    <form method="POST" action="{{ route('attendance.store') }}" id="attendanceForm">
        @csrf
        <input type="hidden" name="attendance_date" value="{{ $date }}">
        <input type="hidden" name="classroom_id"    value="{{ $classroomId }}">

        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <div>
                    <i class="bi bi-list-check me-2"></i>
                    <strong>វត្តមានថ្ងៃទី {{ \Carbon\Carbon::parse($date)->locale('km')->isoFormat('DD MMMM YYYY') }}</strong>
                </div>
                <span class="badge bg-light text-dark">{{ $students->count() }} នាក់</span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover mb-0" id="attendanceTable">
                    <thead>
                        <tr>
                            <th style="width:50px">#</th>
                            <th style="width:60px">រូប</th>
                            <th>ឈ្មោះ / លេខ</th>
                            <th style="width:120px">ថ្នាក់</th>
                            <th style="width:280px">វត្តមាន</th>
                            <th style="width:120px">ម៉ោងចូល</th>
                            <th>កំណត់ចំណាំ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $i => $student)
                        @php
                            $att    = $attendances->get($student->id);
                            $status = $att?->status ?? 'Present';
                        @endphp
                        <tr class="att-row" data-status="{{ $status }}" id="row-{{ $student->id }}">
                            <td class="text-muted">{{ $i + 1 }}</td>

                            {{-- Photo --}}
                            <td>
                                @if($student->photo)
                                    <img src="{{ asset('storage/'.$student->photo) }}"
                                         class="student-photo" alt="">
                                @else
                                    <div class="student-avatar-sm">{{ mb_substr($student->name, 0, 1) }}</div>
                                @endif
                            </td>

                            {{-- Name --}}
                            <td>
                                <div class="fw-semibold">{{ $student->name }}</div>
                                <small class="text-muted">{{ $student->student_id }}</small>
                                <input type="hidden" name="attendances[{{ $i }}][student_id]" value="{{ $student->id }}">
                            </td>

                            {{-- Classroom --}}
                            <td>
                                <span class="badge bg-secondary bg-opacity-10 text-secondary" style="font-size:0.75rem;">
                                    {{ $student->classroom?->grade ?? '—' }}
                                </span>
                            </td>

                            {{-- Tick Buttons --}}
                            <td>
                                <div class="btn-group att-btn-group" role="group">
                                    <input type="radio"
                                           class="btn-check"
                                           name="attendances[{{ $i }}][status]"
                                           id="p_{{ $student->id }}"
                                           value="Present"
                                           {{ $status === 'Present' ? 'checked' : '' }}
                                           onchange="updateRow({{ $student->id }}, 'Present')">
                                    <label class="btn btn-sm btn-outline-success" for="p_{{ $student->id }}">
                                        <i class="bi bi-check-lg me-1"></i>Present
                                    </label>

                                    <input type="radio"
                                           class="btn-check"
                                           name="attendances[{{ $i }}][status]"
                                           id="l_{{ $student->id }}"
                                           value="Late"
                                           {{ $status === 'Late' ? 'checked' : '' }}
                                           onchange="updateRow({{ $student->id }}, 'Late')">
                                    <label class="btn btn-sm btn-outline-warning" for="l_{{ $student->id }}">
                                        <i class="bi bi-clock me-1"></i>Late
                                    </label>

                                    <input type="radio"
                                           class="btn-check"
                                           name="attendances[{{ $i }}][status]"
                                           id="a_{{ $student->id }}"
                                           value="Absent"
                                           {{ $status === 'Absent' ? 'checked' : '' }}
                                           onchange="updateRow({{ $student->id }}, 'Absent')">
                                    <label class="btn btn-sm btn-outline-danger" for="a_{{ $student->id }}">
                                        <i class="bi bi-x-lg me-1"></i>Absent
                                    </label>
                                </div>
                            </td>

                            {{-- Check-in time --}}
                            <td>
                                <input type="time"
                                       class="form-control form-control-sm"
                                       name="attendances[{{ $i }}][check_in_time]"
                                       value="{{ $att?->check_in_time ? \Carbon\Carbon::parse($att->check_in_time)->format('H:i') : '' }}"
                                       style="width:100px;">
                            </td>

                            {{-- Note --}}
                            <td>
                                <input type="text"
                                       class="form-control form-control-sm"
                                       name="attendances[{{ $i }}][note]"
                                       value="{{ $att?->note ?? '' }}"
                                       placeholder="កំណត់ចំណាំ...">
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- SAVE BAR --}}
            <div class="card-footer d-flex align-items-center justify-content-between flex-wrap gap-2 py-3">
                <div class="d-flex gap-2 flex-wrap">
                    <button type="button" class="btn btn-sm btn-outline-success" onclick="tickAll('Present')">
                        <i class="bi bi-check-all me-1"></i>Present ទាំងអស់
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="tickAll('Absent')">
                        <i class="bi bi-x-circle me-1"></i>Absent ទាំងអស់
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="resetAll()">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                    </button>
                </div>
                <button type="submit" class="btn btn-primary px-4" id="saveBtn">
                    <i class="bi bi-save me-2"></i>រក្សាទុកវត្តមាន
                </button>
            </div>
        </div>
    </form>

    @else
    {{-- Empty state --}}
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="bi bi-people empty-icon text-muted opacity-25 mb-3"></i>
            <h5 class="text-muted">មិនមានសិស្ស</h5>
            <p class="text-muted mb-3">
                @if($classroomId)
                    ថ្នាក់នេះមិនទាន់មានសិស្សសកម្ម
                @else
                    សូមជ្រើសថ្នាក់ ឬ បន្ថែមសិស្សជាមុនសិន
                @endif
            </p>
            <a href="{{ route('students.create') }}" class="btn btn-primary">
                <i class="bi bi-plus me-1"></i>បន្ថែមសិស្ស
            </a>
        </div>
    </div>
    @endif

</div>
@endsection

@push('styles')
<style>
    /* ===== Tick Buttons ===== */
    .att-btn-group .btn { font-size: 0.8rem; padding: 5px 10px; border-radius: 0; }
    .att-btn-group .btn:first-of-type { border-radius: 8px 0 0 8px; }
    .att-btn-group .btn:last-of-type  { border-radius: 0 8px 8px 0; }

    /* Row highlight by status */
    .att-row[data-status="Present"] { background-color: rgba(16,185,129,0.04); }
    .att-row[data-status="Absent"]  { background-color: rgba(239,68,68,0.05); }
    .att-row[data-status="Late"]    { background-color: rgba(245,158,11,0.05); }

    /* Avatar fallback */
    .student-avatar-sm {
        width: 36px; height: 36px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        display: flex; align-items: center; justify-content: center;
        font-weight: 700; font-size: 0.9rem;
    }

    /* Sticky save bar on mobile */
    @media (max-width: 768px) {
        .card-footer { position: sticky; bottom: 0; z-index: 10; background: var(--card-bg); }
        .att-btn-group .btn { padding: 4px 7px; font-size: 0.75rem; }
    }
</style>
@endpush

@push('scripts')
<script>
    // Update row highlight when status changes
    function updateRow(studentId, status) {
        const row = document.getElementById('row-' + studentId);
        row.setAttribute('data-status', status);
        updateCounts();
    }

    // Tick all students with one status
    function tickAll(status) {
        document.querySelectorAll('.att-row').forEach(row => {
            const sid = row.id.replace('row-', '');
            const radio = document.getElementById(
                (status === 'Present' ? 'p_' : status === 'Late' ? 'l_' : 'a_') + sid
            );
            if (radio) { radio.checked = true; row.setAttribute('data-status', status); }
        });
        updateCounts();
    }

    // Reset to Present
    function resetAll() { tickAll('Present'); }

    // Live counter update
    function updateCounts() {
        let present = 0, absent = 0, late = 0;
        document.querySelectorAll('.att-row').forEach(row => {
            const s = row.getAttribute('data-status');
            if (s === 'Present') present++;
            else if (s === 'Absent') absent++;
            else if (s === 'Late')   { late++; present++; }
        });
        document.getElementById('count-present').textContent = present;
        document.getElementById('count-absent').textContent  = absent;
        document.getElementById('count-late').textContent    = late;
    }

    // Listen to all radio changes
    document.querySelectorAll('input[type="radio"][name*="[status]"]').forEach(radio => {
        radio.addEventListener('change', updateCounts);
    });

    // Loading on save
    document.getElementById('attendanceForm')?.addEventListener('submit', function() {
        const btn = document.getElementById('saveBtn');
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>កំពុងរក្សាទុក...';
        btn.disabled = true;
    });

    // Warn before leaving unsaved
    let dirty = false;
    document.getElementById('attendanceForm')?.addEventListener('change', () => dirty = true);
    document.getElementById('attendanceForm')?.addEventListener('submit', () => dirty = false);
    window.addEventListener('beforeunload', e => { if (dirty) { e.preventDefault(); e.returnValue = ''; } });
</script>
@endpush
