@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-door-open-fill"></i> គ្រប់គ្រងបន្ទប់រៀន</h2>
        <a href="{{ route('classrooms.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> បន្ថែមបន្ទប់រៀនថ្មី
        </a>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card stat-card primary">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">សរុបបន្ទប់រៀន</h6>
                            <h2 class="mb-0">{{ $classrooms->count() }}</h2>
                        </div>
                        <div class="text-primary">
                            <i class="bi bi-door-open-fill" style="font-size: 3rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card stat-card success">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">បន្ទប់រៀនសកម្ម</h6>
                            <h2 class="mb-0">{{ $classrooms->where('is_active', true)->count() }}</h2>
                        </div>
                        <div class="text-success">
                            <i class="bi bi-check-circle-fill" style="font-size: 3rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card stat-card info">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">សរុបសិស្ស</h6>
                            <h2 class="mb-0">{{ $classrooms->sum('students_count') }}</h2>
                        </div>
                        <div class="text-info">
                            <i class="bi bi-people-fill" style="font-size: 3rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card stat-card warning">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">មធ្យមភាគសិស្ស/ថ្នាក់</h6>
                            <h2 class="mb-0">{{ $classrooms->count() > 0 ? round($classrooms->sum('students_count') / $classrooms->count(), 1) : 0 }}</h2>
                        </div>
                        <div class="text-warning">
                            <i class="bi bi-graph-up-arrow" style="font-size: 3rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Classrooms Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="bi bi-list-ul"></i> បញ្ជីបន្ទប់រៀន</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover data-table">
                    <thead>
                        <tr>
                            <th>កម្រិតថ្នាក់</th>
                            <th>ឈ្មោះបន្ទប់រៀន</th>
                            <th>លេខបន្ទប់</th>
                            <th>ចំនួនសិស្ស</th>
                            <th>ចំនួនអតិបរមា</th>
                            <th>ស្ថានភាព</th>
                            <th>សកម្មភាព</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($classrooms as $classroom)
                        <tr>
                            <td>
                                <span class="badge bg-primary">{{ $classroom->grade }}</span>
                            </td>
                            <td>
                                <strong>{{ $classroom->name }}</strong>
                                @if($classroom->description)
                                    <br><small class="text-muted">{{ Str::limit($classroom->description, 50) }}</small>
                                @endif
                            </td>
                            <td>
                                @if($classroom->room_number)
                                    <span class="badge bg-secondary">{{ $classroom->room_number }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <span class="me-2">{{ $classroom->students_count }}</span>
                                    @if($classroom->students_count > 0)
                                        <div class="progress" style="width: 60px; height: 8px;">
                                            <div class="progress-bar" role="progressbar" 
                                                 style="width: {{ ($classroom->students_count / $classroom->capacity) * 100 }}%"
                                                 aria-valuenow="{{ $classroom->students_count }}" 
                                                 aria-valuemin="0" 
                                                 aria-valuemax="{{ $classroom->capacity }}">
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td>{{ $classroom->capacity }}</td>
                            <td>
                                @if($classroom->is_active)
                                    <span class="badge bg-success">សកម្ម</span>
                                @else
                                    <span class="badge bg-danger">អសកម្ម</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('classrooms.show', $classroom) }}" 
                                       class="btn btn-sm btn-outline-info" title="មើលលម្អិត">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('classrooms.edit', $classroom) }}" 
                                       class="btn btn-sm btn-outline-primary" title="កែប្រែ">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('classrooms.destroy', $classroom) }}" 
                                          method="POST" 
                                          style="display: inline;"
                                          id="delete-form-{{ $classroom->id }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" 
                                                class="btn btn-sm btn-outline-danger" 
                                                title="លុប"
                                                onclick="confirmDelete('delete-form-{{ $classroom->id }}')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <div class="text-muted">
                                    <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                                    <p class="mt-2">មិនមានបន្ទប់រៀនទេ</p>
                                    <a href="{{ route('classrooms.create') }}" class="btn btn-primary">
                                        <i class="bi bi-plus-circle"></i> បន្ថែមបន្ទប់រៀនដំបូង
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .stat-card.info {
        border-left-color: #17a2b8;
    }
    
    .progress {
        background-color: #e9ecef;
        border-radius: 4px;
    }
    
    .progress-bar {
        background-color: #28a745;
        transition: width 0.3s ease;
    }
</style>
@endpush
@endsection