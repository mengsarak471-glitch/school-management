@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-plus-circle"></i> បន្ថែមបន្ទប់រៀនថ្មី</h2>
        <a href="{{ route('classrooms.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> ត្រលប់ក្រោយ
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-door-open-fill"></i> ព័ត៌មានបន្ទប់រៀន</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('classrooms.store') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="grade" class="form-label">កម្រិតថ្នាក់ <span class="text-danger">*</span></label>
                                    <select class="form-select @error('grade') is-invalid @enderror" 
                                            id="grade" name="grade" required>
                                        <option value="">ជ្រើសរើសកម្រិតថ្នាក់</option>
                                        <option value="ថ្នាក់ទី១" {{ old('grade') == 'ថ្នាក់ទី១' ? 'selected' : '' }}>ថ្នាក់ទី១</option>
                                        <option value="ថ្នាក់ទី២" {{ old('grade') == 'ថ្នាក់ទី២' ? 'selected' : '' }}>ថ្នាក់ទី២</option>
                                        <option value="ថ្នាក់ទី៣" {{ old('grade') == 'ថ្នាក់ទី៣' ? 'selected' : '' }}>ថ្នាក់ទី៣</option>
                                        <option value="ថ្នាក់ទី៤" {{ old('grade') == 'ថ្នាក់ទី៤' ? 'selected' : '' }}>ថ្នាក់ទី៤</option>
                                        <option value="ថ្នាក់ទី៥" {{ old('grade') == 'ថ្នាក់ទី៥' ? 'selected' : '' }}>ថ្នាក់ទី៥</option>
                                        <option value="ថ្នាក់ទី៦" {{ old('grade') == 'ថ្នាក់ទី៦' ? 'selected' : '' }}>ថ្នាក់ទី៦</option>
                                        <option value="ថ្នាក់ទី៧" {{ old('grade') == 'ថ្នាក់ទី៧' ? 'selected' : '' }}>ថ្នាក់ទី៧</option>
                                        <option value="ថ្នាក់ទី៨" {{ old('grade') == 'ថ្នាក់ទី៨' ? 'selected' : '' }}>ថ្នាក់ទី៨</option>
                                        <option value="ថ្នាក់ទី៩" {{ old('grade') == 'ថ្នាក់ទី៩' ? 'selected' : '' }}>ថ្នាក់ទី៩</option>
                                        <option value="ថ្នាក់ទី១០" {{ old('grade') == 'ថ្នាក់ទី១០' ? 'selected' : '' }}>ថ្នាក់ទី១០</option>
                                        <option value="ថ្នាក់ទី១១" {{ old('grade') == 'ថ្នាក់ទី១១' ? 'selected' : '' }}>ថ្នាក់ទី១១</option>
                                        <option value="ថ្នាក់ទី១២" {{ old('grade') == 'ថ្នាក់ទី១២' ? 'selected' : '' }}>ថ្នាក់ទី១២</option>
                                    </select>
                                    @error('grade')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">ឈ្មោះបន្ទប់រៀន <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('name') is-invalid @enderror" 
                                           id="name" 
                                           name="name" 
                                           value="{{ old('name') }}" 
                                           placeholder="ឧ. A, B, C ឬ ពិសេស"
                                           required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="room_number" class="form-label">លេខបន្ទប់</label>
                                    <input type="text" 
                                           class="form-control @error('room_number') is-invalid @enderror" 
                                           id="room_number" 
                                           name="room_number" 
                                           value="{{ old('room_number') }}" 
                                           placeholder="ឧ. 101, 102, A-01">
                                    @error('room_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="capacity" class="form-label">ចំនួនសិស្សអតិបរមា <span class="text-danger">*</span></label>
                                    <input type="number" 
                                           class="form-control @error('capacity') is-invalid @enderror" 
                                           id="capacity" 
                                           name="capacity" 
                                           value="{{ old('capacity', 30) }}" 
                                           min="1" 
                                           max="100"
                                           required>
                                    @error('capacity')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">ការពិពណ៌នា</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" 
                                      name="description" 
                                      rows="3" 
                                      placeholder="ការពិពណ៌នាអំពីបន្ទប់រៀន (ស្រេចចិត្ត)">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" 
                                       type="checkbox" 
                                       id="is_active" 
                                       name="is_active" 
                                       value="1" 
                                       {{ old('is_active', true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    បន្ទប់រៀនសកម្ម
                                </label>
                            </div>
                            <small class="text-muted">បន្ទប់រៀនសកម្មនឹងបង្ហាញក្នុងបញ្ជីជ្រើសរើស</small>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('classrooms.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle"></i> បោះបង់
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> រក្សាទុក
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Auto-generate classroom name based on grade selection
    document.getElementById('grade').addEventListener('change', function() {
        const nameField = document.getElementById('name');
        if (!nameField.value) {
            // Suggest next available letter
            nameField.focus();
        }
    });
</script>
@endpush
@endsection