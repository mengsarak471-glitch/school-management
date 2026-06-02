@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">

    {{-- ===== HEADER ===== --}}
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('students.index') }}" class="btn btn-sm btn-outline-secondary btn-back">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h4 class="mb-0 page-title"><i class="bi bi-person-badge me-2 text-primary"></i>ប្រវត្តិរូបសិស្ស</h4>
            <small class="text-muted">{{ $student->student_id }}</small>
        </div>
        <div class="ms-auto d-flex gap-2">
            <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-warning">
                <i class="bi bi-pencil me-1"></i>កែប្រែ
            </a>
            <form action="{{ route('students.destroy', $student) }}" method="POST" id="deleteForm">
                @csrf @method('DELETE')
                <button type="button" class="btn btn-sm btn-outline-danger"
                        onclick="confirmDelete('deleteForm')">
                    <i class="bi bi-trash me-1"></i>លុប
                </button>
            </form>
        </div>
    </div>

    <div class="row g-4">

        {{-- ===== LEFT COLUMN ===== --}}
        <div class="col-12 col-lg-4">

            {{-- Profile Card --}}
            <div class="card text-center">
                <div class="card-body py-4">

                    {{-- ── CIRCLE PHOTO ── --}}
                    <div class="profile-circle-wrapper mx-auto mb-3">
                        @if($student->photo)
                            <img src="{{ asset('storage/'.$student->photo) }}"
                                 alt="{{ $student->name }}"
                                 class="profile-circle-img">
                        @else
                            <div class="profile-circle-initial">
                                {{ mb_strtoupper(mb_substr($student->name, 0, 1)) }}
                            </div>
                        @endif

                        {{-- Status dot --}}
                        <span class="profile-status-dot
                            {{ $student->status === 'Active' ? 'bg-success' :
                               ($student->status === 'Graduated' ? 'bg-primary' :
                               ($student->status === 'Transferred' ? 'bg-warning' : 'bg-secondary')) }}">
                        </span>
                    </div>

                    {{-- Name & ID --}}
                    <h5 class="fw-bold mb-1">{{ $student->name }}</h5>
                    <code class="text-muted" style="font-size:0.85rem;">{{ $student->student_id }}</code>

                    {{-- Badges --}}
                    <div class="d-flex justify-content-center gap-2 mt-2 mb-3 flex-wrap">
                        <span class="badge {{ $student->gender === 'Male' ? 'bg-primary' : 'bg-danger' }} bg-opacity-15
                                     {{ $student->gender === 'Male' ? 'text-primary' : 'text-danger' }}">
                            <i class="bi bi-gender-{{ $student->gender === 'Male' ? 'male' : 'female' }} me-1"></i>
                            {{ $student->gender === 'Male' ? 'ប្រុស' : 'ស្រី' }}
                        </span>
                        <span class="badge
                            {{ $student->status === 'Active' ? 'bg-success' :
                               ($student->status === 'Graduated' ? 'bg-primary' :
                               ($student->status === 'Transferred' ? 'bg-warning text-dark' : 'bg-secondary')) }}">
                            {{ match($student->status ?? 'Active') {
                                'Active'      => 'សកម្ម',
                                'Inactive'    => 'មិនសកម្ម',
                                'Graduated'   => 'បានបញ្ចប់',
                                'Transferred' => 'ផ្ទេរ',
                                default       => $student->status
                            } }}
                        </span>
                        @if($student->classroom)
                            <span class="badge bg-secondary bg-opacity-15 text-secondary">
                                <i class="bi bi-door-open me-1"></i>{{ $student->classroom->grade }}
                            </span>
                        @endif
                    </div>

                    {{-- Attendance Ring --}}
                    @php $pct = $attendancePercentage; $ringColor = $pct >= 80 ? '#10b981' : ($pct >= 60 ? '#f59e0b' : '#ef4444'); @endphp
                    <div class="attendance-ring-wrapper mx-auto mb-3">
                        <svg viewBox="0 0 80 80" class="attendance-ring">
                            <circle cx="40" cy="40" r="34" fill="none" stroke="var(--border-color)" stroke-width="7"/>
                            <circle cx="40" cy="40" r="34" fill="none"
                                    stroke="{{ $ringColor }}" stroke-width="7"
                                    stroke-linecap="round"
                                    stroke-dasharray="{{ round($pct * 2.136) }} 213.6"
                                    transform="rotate(-90 40 40)"/>
                        </svg>
                        <div class="attendance-ring-label">
                            <span style="font-size:1.1rem; font-weight:700; color:{{ $ringColor }};">{{ $pct }}%</span>
                            <span style="font-size:0.65rem; color:var(--muted-color);">វត្តមាន</span>
                        </div>
                    </div>

                    {{-- Action buttons --}}
                    <div class="d-grid gap-2 px-2">
                        <a href="{{ route('students.edit', $student) }}" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil me-1"></i>កែប្រែព័ត៌មាន
                        </a>
                        <a href="{{ route('attendance.index', ['classroom_id' => $student->classroom_id]) }}"
                           class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-calendar-check me-1"></i>មើលវត្តមាន
                        </a>
                    </div>
                </div>
            </div>

            {{-- Info Card --}}
            <div class="card mt-3">
                <div class="card-header">
                    <i class="bi bi-info-circle me-2"></i>ព័ត៌មានលម្អិត
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0">
                        <tr>
                            <td class="text-muted ps-3" style="width:45%; font-size:0.82rem;">ថ្ងៃខំណើត</td>
                            <td class="fw-semibold" style="font-size:0.85rem;">
                                {{ $student->dob?->format('d/m/Y') ?? '—' }}
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted ps-3" style="font-size:0.82rem;">អាយុ</td>
                            <td class="fw-semibold" style="font-size:0.85rem;">
                                {{ $student->dob ? $student->dob->age . ' ឆ្នាំ' : '—' }}
                            </td>
                        </tr>
                        @if($student->blood_group)
                        <tr>
                            <td class="text-muted ps-3" style="font-size:0.82rem;">ក្រុមឈាម</td>
                            <td><span class="badge bg-danger">{{ $student->blood_group }}</span></td>
                        </tr>
                        @endif
                        <tr>
                            <td class="text-muted ps-3" style="font-size:0.82rem;">ទូរស័ព្ទ</td>
                            <td style="font-size:0.85rem;">{{ $student->phone ?? '—' }}</td>
                        </tr>
                        @if($student->email)
                        <tr>
                            <td class="text-muted ps-3" style="font-size:0.82rem;">អ៊ីម៉ែល</td>
                            <td style="font-size:0.82rem;">{{ $student->email }}</td>
                        </tr>
                        @endif
                        <tr>
                            <td class="text-muted ps-3" style="font-size:0.82rem;">អាសយដ្ឋាន</td>
                            <td style="font-size:0.82rem;">{{ $student->address ?? '—' }}</td>
                        </tr>
                        @if($student->admission_date)
                        <tr>
                            <td class="text-muted ps-3" style="font-size:0.82rem;">ថ្ងៃចុះឈ្មោះ</td>
                            <td style="font-size:0.85rem;">{{ $student->admission_date->format('d/m/Y') }}</td>
                        </tr>
                        @endif
                        @if($student->classroom)
                        <tr>
                            <td class="text-muted ps-3" style="font-size:0.82rem;">ថ្នាក់រៀន</td>
                            <td style="font-size:0.85rem;">{{ $student->classroom->grade }} - {{ $student->classroom->name }}</td>
                        </tr>
                        @endif
                    </table>
                </div>
            </div>

            {{-- Parent Info Card --}}
            @if($student->parent)
            <div class="card mt-3">
                <div class="card-header">
                    <i class="bi bi-people-fill me-2"></i>ឪពុកម្ដាយ
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0">
                        @if($student->parent->father_name)
                        <tr>
                            <td class="text-muted ps-3" style="width:45%; font-size:0.82rem;">ឪពុក</td>
                            <td style="font-size:0.85rem;">{{ $student->parent->father_name }}</td>
                        </tr>
                        @endif
                        @if($student->parent->father_phone)
                        <tr>
                            <td class="text-muted ps-3" style="font-size:0.82rem;">ទូរស័ព្ទឪពុក</td>
                            <td style="font-size:0.85rem;">{{ $student->parent->father_phone }}</td>
                        </tr>
                        @endif
                        @if($student->parent->mother_name)
                        <tr>
                            <td class="text-muted ps-3" style="font-size:0.82rem;">ម្ដាយ</td>
                            <td style="font-size:0.85rem;">{{ $student->parent->mother_name }}</td>
                        </tr>
                        @endif
                        @if($student->parent->mother_phone)
                        <tr>
                            <td class="text-muted ps-3" style="font-size:0.82rem;">ទូរស័ព្ទម្ដាយ</td>
                            <td style="font-size:0.85rem;">{{ $student->parent->mother_phone }}</td>
                        </tr>
                        @endif
                        @if($student->parent->guardian_name)
                        <tr>
                            <td class="text-muted ps-3" style="font-size:0.82rem;">អាណាព្យាបាល</td>
                            <td style="font-size:0.85rem;">{{ $student->parent->guardian_name }}
                                @if($student->parent->guardian_relation)
                                    <small class="text-muted">({{ $student->parent->guardian_relation }})</small>
                                @endif
                            </td>
                        </tr>
                        @endif
                    </table>
                </div>
            </div>
            @endif

        </div>{{-- /col-lg-4 --}}

        {{-- ===== RIGHT COLUMN: Attendance History ===== --}}
        <div class="col-12 col-lg-8">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <span><i class="bi bi-calendar-check me-2"></i>ប្រវត្តិវត្តមាន</span>
                    <span class="badge bg-light text-dark">{{ $attendances->total() }} ថ្ងៃ</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>ថ្ងៃខែ</th>
                                <th>ស្ថានភាព</th>
                                <th>ម៉ោងចូល</th>
                                <th>កំណត់ចំណាំ</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($attendances as $att)
                            <tr>
                                <td>
                                    <div class="fw-semibold" style="font-size:0.875rem;">
                                        {{ \Carbon\Carbon::parse($att->attendance_date)->format('d/m/Y') }}
                                    </div>
                                    <small class="text-muted">
                                        {{ \Carbon\Carbon::parse($att->attendance_date)->locale('en')->shortDayName }}
                                    </small>
                                </td>
                                <td>
                                    @if($att->status === 'Present')
                                        <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Present</span>
                                    @elseif($att->status === 'Absent')
                                        <span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i>Absent</span>
                                    @else
                                        <span class="badge bg-warning text-dark"><i class="bi bi-clock me-1"></i>Late</span>
                                    @endif
                                </td>
                                <td>
                                    <span style="font-size:0.85rem;">
                                        {{ $att->check_in_time ? substr($att->check_in_time,0,5) : '—' }}
                                    </span>
                                    @if($att->is_late && $att->late_minutes > 0)
                                        <small class="text-danger ms-1">(+{{ $att->late_minutes }}នាទី)</small>
                                    @endif
                                </td>
                                <td><small class="text-muted">{{ $att->note ?? '—' }}</small></td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <i class="bi bi-calendar-x empty-icon text-muted opacity-25 mb-2"></i>
                                    <p class="text-muted mb-0">មិនទាន់មានប្រវត្តិវត្តមាន</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($attendances->hasPages())
                <div class="card-footer py-2">
                    {{ $attendances->links() }}
                </div>
                @endif
            </div>
        </div>

    </div>
</div>
@endsection

@push('styles')
<style>
    /* ── CIRCLE PHOTO ── */
    .profile-circle-wrapper {
        position: relative;
        width: 120px; height: 120px;
    }

    .profile-circle-img {
        width: 120px; height: 120px;
        border-radius: 50%;               /* ← CIRCLE */
        object-fit: cover;
        border: 4px solid var(--border-color);
        box-shadow: 0 4px 16px rgba(0,0,0,0.15);
        display: block;
    }

    .profile-circle-initial {
        width: 120px; height: 120px;
        border-radius: 50%;               /* ← CIRCLE */
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        display: flex; align-items: center; justify-content: center;
        font-size: 3rem; font-weight: 700;
        border: 4px solid var(--border-color);
        box-shadow: 0 4px 16px rgba(0,0,0,0.15);
    }

    /* Online/Status dot */
    .profile-status-dot {
        position: absolute;
        bottom: 6px; right: 6px;
        width: 18px; height: 18px;
        border-radius: 50%;
        border: 3px solid var(--card-bg);
        display: block;
    }

    /* ── ATTENDANCE RING ── */
    .attendance-ring-wrapper {
        position: relative;
        width: 90px; height: 90px;
    }

    .attendance-ring {
        width: 90px; height: 90px;
        transform: rotate(0deg);
    }

    .attendance-ring-label {
        position: absolute; inset: 0;
        display: flex; flex-direction: column;
        align-items: center; justify-content: center;
        line-height: 1.2;
    }
</style>
@endpush
