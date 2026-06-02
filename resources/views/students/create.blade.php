@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">

    {{-- Header --}}
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('students.index') }}" class="btn btn-sm btn-outline-secondary btn-back">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h4 class="mb-0 page-title"><i class="bi bi-person-plus me-2 text-primary"></i>បន្ថែមសិស្សថ្មី</h4>
            <small class="text-muted">បំពេញព័ត៌មានសិស្សខាងក្រោម</small>
        </div>
    </div>

    <form action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data" id="studentForm">
        @csrf
        <div class="row g-4">

            {{-- ===== LEFT: Photo + Status ===== --}}
            <div class="col-12 col-lg-3">

                {{-- Profile Photo --}}
                <div class="card text-center">
                    <div class="card-body py-4">
                        <p class="fw-semibold mb-3" style="color:var(--text-color);">រូបភាពប្រវត្តិរូប</p>

                        <div class="photo-upload-wrapper mx-auto mb-3" onclick="document.getElementById('photo').click()">
                            <img id="photoPreview"
                                 src="{{ asset('images/default-avatar.png') }}"
                                 onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTIwIiBoZWlnaHQ9IjEyMCIgdmlld0JveD0iMCAwIDEyMCAxMjAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iNjAiIGN5PSI2MCIgcj0iNjAiIGZpbGw9IiNFNUU3RUIiLz48Y2lyY2xlIGN4PSI2MCIgY3k9IjQ1IiByPSIyMCIgZmlsbD0iI0FEQjVCRCIvPjxlbGxpcHNlIGN4PSI2MCIgY3k9IjEwMCIgcng9IjM1IiByeT0iMjUiIGZpbGw9IiNBREI1QkQiLz48L3N2Zz4='"
                                 alt="រូបភាព" class="photo-preview-img">
                            <div class="photo-upload-overlay">
                                <i class="bi bi-camera-fill"></i>
                            </div>
                        </div>

                        <input type="file" id="photo" name="photo"
                               accept="image/*" class="d-none"
                               onchange="previewPhoto(this)">

                        <p class="text-muted mb-0" style="font-size:0.78rem;">
                            ចុចដើម្បីជ្រើសរូបភាព<br>
                            <span class="text-muted" style="font-size:0.72rem;">JPEG, PNG, JPG · អតិបរមា 3MB</span>
                        </p>
                        @error('photo')
                            <div class="text-danger mt-1" style="font-size:0.8rem;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Status --}}
                <div class="card mt-3">
                    <div class="card-body">
                        <label class="form-label fw-semibold">ស្ថានភាព</label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror">
                            <option value="Active"      {{ old('status','Active') == 'Active'      ? 'selected':'' }}>✅ សកម្ម</option>
                            <option value="Inactive"    {{ old('status') == 'Inactive'    ? 'selected':'' }}>⏸ មិនសកម្ម</option>
                            <option value="Graduated"   {{ old('status') == 'Graduated'   ? 'selected':'' }}>🎓 បានបញ្ចប់</option>
                            <option value="Transferred" {{ old('status') == 'Transferred' ? 'selected':'' }}>🔄 ផ្ទេរ</option>
                        </select>
                        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                {{-- Admission date --}}
                <div class="card mt-3">
                    <div class="card-body">
                        <label class="form-label fw-semibold">ថ្ងៃចុះឈ្មោះ</label>
                        <input type="date" name="admission_date"
                               class="form-control @error('admission_date') is-invalid @enderror"
                               value="{{ old('admission_date', date('Y-m-d')) }}">
                        @error('admission_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

            </div>{{-- /col-lg-3 --}}

            {{-- ===== RIGHT: Form Sections ===== --}}
            <div class="col-12 col-lg-9">

                {{-- ── Section 1: Personal Info ── --}}
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="bi bi-person-fill me-2"></i>ព័ត៌មានផ្ទាល់ខ្លួន
                    </div>
                    <div class="card-body">
                        <div class="row g-3">

                            {{-- Student ID --}}
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold">
                                    លេខសិស្ស <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-hash"></i></span>
                                    <input type="text" name="student_id"
                                           class="form-control @error('student_id') is-invalid @enderror"
                                           value="{{ old('student_id') }}"
                                           placeholder="ឧ. STU001" required>
                                    @error('student_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            {{-- Full Name --}}
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold">
                                    ឈ្មោះពេញ <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                                    <input type="text" name="name"
                                           class="form-control @error('name') is-invalid @enderror"
                                           value="{{ old('name') }}"
                                           placeholder="ឈ្មោះ និង នាមត្រកូល" required>
                                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            {{-- Gender --}}
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold">
                                    ភេទ <span class="text-danger">*</span>
                                </label>
                                <div class="d-flex gap-3 align-items-center mt-1">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="gender"
                                               id="genderMale" value="Male"
                                               {{ old('gender') == 'Male' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="genderMale">
                                            <i class="bi bi-gender-male text-primary me-1"></i>ប្រុស
                                        </label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="gender"
                                               id="genderFemale" value="Female"
                                               {{ old('gender') == 'Female' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="genderFemale">
                                            <i class="bi bi-gender-female text-danger me-1"></i>ស្រី
                                        </label>
                                    </div>
                                </div>
                                @error('gender')<div class="text-danger" style="font-size:0.8rem;">{{ $message }}</div>@enderror
                            </div>

                            {{-- Date of Birth --}}
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold">
                                    ថ្ងៃខែឆ្នាំកំណើត <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-calendar-date"></i></span>
                                    <input type="date" name="dob"
                                           class="form-control @error('dob') is-invalid @enderror"
                                           value="{{ old('dob') }}"
                                           max="{{ date('Y-m-d') }}" required>
                                    @error('dob')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            {{-- Blood Group --}}
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold">ក្រុមឈាម</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-droplet-fill text-danger"></i></span>
                                    <select name="blood_group" class="form-select @error('blood_group') is-invalid @enderror">
                                        <option value="">-- ជ្រើស --</option>
                                        @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg)
                                            <option value="{{ $bg }}" {{ old('blood_group') == $bg ? 'selected':'' }}>{{ $bg }}</option>
                                        @endforeach
                                    </select>
                                    @error('blood_group')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            {{-- Classroom --}}
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold">
                                    ថ្នាក់រៀន <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-door-open"></i></span>
                                    <select name="classroom_id"
                                            class="form-select @error('classroom_id') is-invalid @enderror" required>
                                        <option value="">-- ជ្រើសថ្នាក់ --</option>
                                        @foreach($classrooms as $cls)
                                            <option value="{{ $cls->id }}"
                                                {{ old('classroom_id', $selectedClassroom) == $cls->id ? 'selected':'' }}>
                                                {{ $cls->grade }} - {{ $cls->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('classroom_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- ── Section 2: Contact Info ── --}}
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="bi bi-telephone-fill me-2"></i>ព័ត៌មានទំនាក់ទំនង
                    </div>
                    <div class="card-body">
                        <div class="row g-3">

                            {{-- Phone --}}
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold">
                                    លេខទូរស័ព្ទ <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">🇰🇭 +855</span>
                                    <input type="tel" name="phone"
                                           class="form-control @error('phone') is-invalid @enderror"
                                           value="{{ old('phone') }}"
                                           placeholder="012 345 678" required>
                                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            {{-- Email --}}
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold">អ៊ីម៉ែល</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                    <input type="email" name="email"
                                           class="form-control @error('email') is-invalid @enderror"
                                           value="{{ old('email') }}"
                                           placeholder="student@example.com">
                                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            {{-- Address --}}
                            <div class="col-12">
                                <label class="form-label fw-semibold">
                                    អាសយដ្ឋាន <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                                    <textarea name="address" rows="2"
                                              class="form-control @error('address') is-invalid @enderror"
                                              placeholder="ភូមិ ឃុំ ស្រុក ខេត្ត..." required>{{ old('address') }}</textarea>
                                    @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- ── Section 3: Parent/Guardian ── --}}
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="bi bi-people-fill me-2"></i>ព័ត៌មានឪពុកម្ដាយ / អាណាព្យាបាល
                    </div>
                    <div class="card-body">
                        <div class="row g-3">

                            {{-- Father Name --}}
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold">ឈ្មោះឪពុក</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                                    <input type="text" name="father_name"
                                           class="form-control @error('father_name') is-invalid @enderror"
                                           value="{{ old('father_name') }}"
                                           placeholder="ឈ្មោះឪពុក">
                                    @error('father_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            {{-- Father Phone --}}
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold">លេខទូរស័ព្ទឪពុក</label>
                                <div class="input-group">
                                    <span class="input-group-text">🇰🇭 +855</span>
                                    <input type="tel" name="father_phone"
                                           class="form-control @error('father_phone') is-invalid @enderror"
                                           value="{{ old('father_phone') }}"
                                           placeholder="012 345 678">
                                    @error('father_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            {{-- Mother Name --}}
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold">ឈ្មោះម្ដាយ</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                                    <input type="text" name="mother_name"
                                           class="form-control @error('mother_name') is-invalid @enderror"
                                           value="{{ old('mother_name') }}"
                                           placeholder="ឈ្មោះម្ដាយ">
                                    @error('mother_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            {{-- Mother Phone --}}
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold">លេខទូរស័ព្ទម្ដាយ</label>
                                <div class="input-group">
                                    <span class="input-group-text">🇰🇭 +855</span>
                                    <input type="tel" name="mother_phone"
                                           class="form-control @error('mother_phone') is-invalid @enderror"
                                           value="{{ old('mother_phone') }}"
                                           placeholder="012 345 678">
                                    @error('mother_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            {{-- Divider --}}
                            <div class="col-12">
                                <hr class="my-1">
                                <small class="text-muted"><i class="bi bi-shield-person me-1"></i>អាណាព្យាបាល (ប្រសិនបើខុសពីឪពុកម្ដាយ)</small>
                            </div>

                            {{-- Guardian Name --}}
                            <div class="col-12 col-md-4">
                                <label class="form-label fw-semibold">ឈ្មោះអាណាព្យាបាល</label>
                                <input type="text" name="guardian_name"
                                       class="form-control @error('guardian_name') is-invalid @enderror"
                                       value="{{ old('guardian_name') }}"
                                       placeholder="ឈ្មោះ">
                                @error('guardian_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            {{-- Guardian Phone --}}
                            <div class="col-12 col-md-4">
                                <label class="form-label fw-semibold">លេខទូរស័ព្ទ</label>
                                <input type="tel" name="guardian_phone"
                                       class="form-control @error('guardian_phone') is-invalid @enderror"
                                       value="{{ old('guardian_phone') }}"
                                       placeholder="012 345 678">
                                @error('guardian_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            {{-- Guardian Relation --}}
                            <div class="col-12 col-md-4">
                                <label class="form-label fw-semibold">ទំនាក់ទំនង</label>
                                <select name="guardian_relation" class="form-select @error('guardian_relation') is-invalid @enderror">
                                    <option value="">-- ជ្រើស --</option>
                                    <option value="បងប្អូន"   {{ old('guardian_relation')=='បងប្អូន'   ?'selected':'' }}>បងប្អូន</option>
                                    <option value="ជីដូនជីតា" {{ old('guardian_relation')=='ជីដូនជីតា' ?'selected':'' }}>ជីដូនជីតា</option>
                                    <option value="មីង/ពូ"    {{ old('guardian_relation')=='មីង/ពូ'    ?'selected':'' }}>មីង / ពូ</option>
                                    <option value="ផ្សេងៗ"    {{ old('guardian_relation')=='ផ្សេងៗ'    ?'selected':'' }}>ផ្សេងៗ</option>
                                </select>
                                @error('guardian_relation')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                        </div>
                    </div>
                </div>

                {{-- ── Action Buttons ── --}}
                <div class="d-flex justify-content-end gap-3 pb-4">
                    <a href="{{ route('students.index') }}" class="btn btn-outline-secondary px-4">
                        <i class="bi bi-x-circle me-2"></i>បោះបង់
                    </a>
                    <button type="submit" class="btn btn-primary px-5" id="submitBtn">
                        <i class="bi bi-check-circle me-2"></i>រក្សាទុក
                    </button>
                </div>

            </div>{{-- /col-lg-9 --}}
        </div>
    </form>

</div>
@endsection

@push('styles')
<style>
    /* Photo upload circle */
    .photo-upload-wrapper {
        width: 130px; height: 130px;
        border-radius: 50%;
        overflow: hidden;
        position: relative;
        cursor: pointer;
        border: 3px solid var(--border-color);
        transition: border-color 0.2s;
    }
    .photo-upload-wrapper:hover { border-color: #667eea; }

    .photo-preview-img {
        width: 100%; height: 100%;
        object-fit: cover;
        display: block;
    }

    .photo-upload-overlay {
        position: absolute;
        inset: 0;
        background: rgba(0,0,0,0.45);
        display: flex; align-items: center; justify-content: center;
        opacity: 0;
        transition: opacity 0.2s;
        color: white;
        font-size: 1.6rem;
    }
    .photo-upload-wrapper:hover .photo-upload-overlay { opacity: 1; }

    /* Input group text in dark mode */
    [data-theme="dark"] .input-group-text {
        background-color: var(--table-head-bg);
        border-color: var(--border-color);
        color: var(--text-color);
    }

    /* Section card header already styled globally */
    .form-check-input:checked { background-color: #667eea; border-color: #667eea; }
</style>
@endpush

@push('scripts')
<script>
    function previewPhoto(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = e => {
                document.getElementById('photoPreview').src = e.target.result;
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Loading on submit
    document.getElementById('studentForm').addEventListener('submit', function() {
        const btn = document.getElementById('submitBtn');
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>កំពុងរក្សាទុក...';
        btn.disabled = true;
    });
</script>
@endpush
