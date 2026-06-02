@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">

    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('classrooms.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div class="flex-fill">
            <h4 class="mb-0">{{ $classroom->full_name }}</h4>
        </div>
        <a href="{{ route('classrooms.edit', $classroom) }}" class="btn btn-sm btn-warning">
            <i class="bi bi-pencil me-1"></i>កែប្រែ
        </a>
    </div>

    <div class="row g-3">
        <!-- Class Info -->
        <div class="col-12 col-md-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5><i class="bi bi-info-circle me-2"></i>ព័ត៌មានថ្នាក់</h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm mb-0">
                        <tr>
                            <td class="text-muted" style="width:40%">ឈ្មោះថ្នាក់</td>
                            <td><strong>{{ $classroom->full_name }}</strong></td>
                        </tr>
                        <tr>
                            <td class="text-muted">ថ្នាក់ទី</td>
                            <td>{{ $classroom->grade }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">ផ្នែក</td>
                            <td>{{ $classroom->section ?? '—' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">គ្រូថ្នាក់</td>
                            <td>{{ $classroom->teacher_name ?? '—' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">លេខបន្ទប់</td>
                            <td>{{ $classroom->room_number ?? '—' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">ចំនួនសិស្ស</td>
                            <td>
                                <strong>{{ $classroom->student_count }}</strong>
                                / {{ $classroom->capacity }} នាក់
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted">ស្ថានភាព</td>
                            <td>
                                <span class="badge {{ $classroom->is_active ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $classroom->is_active ? 'សកម្ម' : 'មិនសកម្ម' }}
                                </span>
                            </td>
                        </tr>
                    </table>

                    @php
                        $pct = $classroom->capacity > 0
                            ? min(100, round(($classroom->student_count / $classroom->capacity) * 100))
                            : 0;
                        $barColor = $pct >= 90 ? 'danger' : ($pct >= 70 ? 'warning' : 'success');
                    @endphp
                    <div class="mt-3">
                        <div class="d-flex justify-content-between mb-1">
                            <small class="text-muted">សមត្ថភាព</small>
                            <small class="text-muted">{{ $pct }}%</small>
                        </div>
                        <div class="progress" style="height:8px;border-radius:4px;">
                            <div class="progress-bar bg-{{ $barColor }}" style="width:{{ $pct }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Students List -->
        <div class="col-12 col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5><i class="bi bi-people-fill me-2"></i>បញ្ជីសិស្ស</h5>
                    <a href="{{ route('students.create') }}" class="btn btn-sm btn-light btn-outline-light">
                        <i class="bi bi-plus"></i> បន្ថែម
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>រូបភាព</th>
                                    <th>លេខសិស្ស</th>
                                    <th>ឈ្មោះ</th>
                                    <th>ភេទ</th>
                                    <th>លេខទូរស័ព្ទ</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($classroom->students as $student)
                                <tr>
                                    <td>
                                        @if($student->photo)
                                            <img src="{{ asset('storage/'.$student->photo) }}"
                                                 class="student-photo" alt="">
                                        @else
                                            <div class="student-avatar">{{ substr($student->name,0,1) }}</div>
                                        @endif
                                    </td>
                                    <td><code>{{ $student->student_id }}</code></td>
                                    <td>{{ $student->name }}</td>
                                    <td>
                                        <span class="badge {{ $student->gender=='Male' ? 'bg-primary' : 'bg-danger' }} bg-opacity-10
                                              {{ $student->gender=='Male' ? 'text-primary' : 'text-danger' }}">
                                            {{ $student->gender=='Male' ? 'ប្រុស' : 'ស្រី' }}
                                        </span>
                                    </td>
                                    <td>{{ $student->phone ?? '—' }}</td>
                                    <td>
                                        <a href="{{ route('students.show', $student) }}"
                                           class="btn btn-sm btn-outline-info">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        <i class="bi bi-people" style="font-size:2rem;opacity:0.3;"></i>
                                        <p class="mt-2 mb-0">មិនទាន់មានសិស្ស</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
