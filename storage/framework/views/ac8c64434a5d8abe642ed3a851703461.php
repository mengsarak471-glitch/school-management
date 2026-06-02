<?php $__env->startSection('content'); ?>
<div class="container-fluid">

    
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="page-title mb-1">
                <i class="bi bi-people-fill me-2 text-primary"></i>គ្រប់គ្រងសិស្ស
            </h2>
            <p class="text-muted mb-0 small">
                <i class="bi bi-info-circle me-1"></i>
                គ្រប់គ្រង និងតាមដានព័ត៌មានសិស្សទាំងអស់
            </p>
        </div>
        <a href="<?php echo e(route('students.create')); ?>" class="btn btn-primary shadow-sm">
            <i class="bi bi-plus-circle me-1"></i> បន្ថែមសិស្សថ្មី
        </a>
    </div>

    
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-light">
            <h6 class="mb-0">
                <i class="bi bi-funnel me-2"></i>ស្វែងរក និងតម្រង
            </h6>
        </div>
        <div class="card-body">
            <form action="<?php echo e(route('students.index')); ?>" method="GET" class="row g-3">
                <div class="col-md-4">
                    <label for="search" class="form-label fw-semibold">
                        <i class="bi bi-search me-1"></i>ស្វែងរក
                    </label>
                    <input type="text" name="search" id="search" class="form-control"
                           placeholder="ស្វែងរកតាមឈ្មោះ ឬលេខសិស្ស..."
                           value="<?php echo e(request('search')); ?>">
                </div>
                <div class="col-md-4">
                    <label for="classroom_id" class="form-label fw-semibold">
                        <i class="bi bi-door-open me-1"></i>បន្ទប់រៀន
                    </label>
                    <select name="classroom_id" id="classroom_id" class="form-select">
                        <option value="">ជ្រើសរើសបន្ទប់រៀន...</option>
                        <?php $__currentLoopData = $classrooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $classroom): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($classroom->id); ?>"
                                    <?php echo e(request('classroom_id') == $classroom->id ? 'selected' : ''); ?>>
                                <?php echo e($classroom->grade); ?> - <?php echo e($classroom->name); ?>

                                <?php if($classroom->room_number): ?>
                                    (បន្ទប់: <?php echo e($classroom->room_number); ?>)
                                <?php endif; ?>
                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-4 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">
                        <i class="bi bi-search me-1"></i> ស្វែងរក
                    </button>
                    <a href="<?php echo e(route('students.index')); ?>" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-clockwise"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card stat-card primary h-100 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1 small fw-semibold">សរុបសិស្ស</h6>
                            <h2 class="mb-0 fw-bold text-primary"><?php echo e($students->total()); ?></h2>
                            <small class="text-muted">នាក់</small>
                        </div>
                        <div class="stat-icon text-primary opacity-75">
                            <i class="bi bi-people-fill"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card stat-card success h-100 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1 small fw-semibold">សិស្សប្រុស</h6>
                            <h2 class="mb-0 fw-bold text-success"><?php echo e($students->where('gender', 'Male')->count()); ?></h2>
                            <small class="text-muted">នាក់</small>
                        </div>
                        <div class="stat-icon text-success opacity-75">
                            <i class="bi bi-person-fill"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card stat-card danger h-100 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1 small fw-semibold">សិស្សស្រី</h6>
                            <h2 class="mb-0 fw-bold text-danger"><?php echo e($students->where('gender', 'Female')->count()); ?></h2>
                            <small class="text-muted">នាក់</small>
                        </div>
                        <div class="stat-icon text-danger opacity-75">
                            <i class="bi bi-person-dress"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card stat-card info h-100 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1 small fw-semibold">បន្ទប់រៀន</h6>
                            <h2 class="mb-0 fw-bold text-info"><?php echo e($classrooms->count()); ?></h2>
                            <small class="text-muted">បន្ទប់</small>
                        </div>
                        <div class="stat-icon text-info opacity-75">
                            <i class="bi bi-door-open-fill"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="card shadow-sm">
        <div class="card-header bg-gradient d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2">
            <h5 class="mb-0 text-white">
                <i class="bi bi-list-ul me-2"></i>បញ្ជីសិស្ស
                <span class="badge bg-white text-primary ms-2"><?php echo e($students->total()); ?> នាក់</span>
            </h5>
            <?php if(request('classroom_id')): ?>
                <?php $selectedClassroom = $classrooms->find(request('classroom_id')); ?>
                <?php if($selectedClassroom): ?>
                    <span class="badge bg-white text-dark">
                        <i class="bi bi-funnel-fill me-1"></i>
                        <?php echo e($selectedClassroom->grade); ?> - <?php echo e($selectedClassroom->name); ?>

                    </span>
                <?php endif; ?>
            <?php endif; ?>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4 border-0">
                                <i class="bi bi-image me-1"></i>រូបភាព
                            </th>
                            <th class="border-0">
                                <i class="bi bi-hash me-1"></i>លេខសិស្ស
                            </th>
                            <th class="border-0">
                                <i class="bi bi-person me-1"></i>ឈ្មោះ
                            </th>
                            <th class="border-0">
                                <i class="bi bi-door-open me-1"></i>បន្ទប់រៀន
                            </th>
                            <th class="border-0">
                                <i class="bi bi-gender-ambiguous me-1"></i>ភេទ
                            </th>
                            <th class="border-0">
                                <i class="bi bi-calendar me-1"></i>ថ្ងៃកំណើត
                            </th>
                            <th class="border-0">
                                <i class="bi bi-telephone me-1"></i>ទូរស័ព្ទ
                            </th>
                            <th class="border-0 text-center">
                                <i class="bi bi-gear me-1"></i>សកម្មភាព
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="border-bottom">
                            <td class="ps-4">
                                <?php if($student->photo): ?>
                                    <img src="<?php echo e(asset('storage/' . $student->photo)); ?>"
                                         alt="<?php echo e($student->name); ?>"
                                         class="student-photo border border-2 border-light shadow-sm">
                                <?php else: ?>
                                    <div class="student-photo bg-gradient-primary d-flex align-items-center justify-content-center text-white fw-bold shadow-sm">
                                        <?php echo e(substr($student->name, 0, 1)); ?>

                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <code class="bg-light px-2 py-1 rounded"><?php echo e($student->student_id); ?></code>
                            </td>
                            <td>
                                <div class="fw-semibold"><?php echo e($student->name); ?></div>
                            </td>
                            <td>
                                <?php if($student->classroom): ?>
                                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25">
                                        <?php echo e($student->classroom->grade); ?>

                                    </span>
                                    <div class="small text-muted mt-1"><?php echo e($student->classroom->name); ?></div>
                                <?php else: ?>
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary">មិនបានកំណត់</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($student->gender == 'Male'): ?>
                                    <span class="badge bg-primary bg-opacity-10 text-primary">
                                        <i class="bi bi-person me-1"></i>ប្រុស
                                    </span>
                                <?php elseif($student->gender == 'Female'): ?>
                                    <span class="badge bg-danger bg-opacity-10 text-danger">
                                        <i class="bi bi-person-dress me-1"></i>ស្រី
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary">ផ្សេងទៀត</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="text-muted"><?php echo e($student->dob->format('d/m/Y')); ?></span>
                            </td>
                            <td>
                                <?php if($student->phone): ?>
                                    <a href="tel:<?php echo e($student->phone); ?>" class="text-decoration-none">
                                        <?php echo e($student->phone); ?>

                                    </a>
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="<?php echo e(route('students.show', $student)); ?>"
                                       class="btn btn-sm btn-outline-info" 
                                       title="មើលលម្អិត"
                                       data-bs-toggle="tooltip">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="<?php echo e(route('students.edit', $student)); ?>"
                                       class="btn btn-sm btn-outline-primary" 
                                       title="កែប្រែ"
                                       data-bs-toggle="tooltip">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="<?php echo e(route('students.destroy', $student)); ?>"
                                          method="POST"
                                          style="display: inline;"
                                          id="delete-form-<?php echo e($student->id); ?>">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="button"
                                                class="btn btn-sm btn-outline-danger"
                                                onclick="confirmDelete('delete-form-<?php echo e($student->id); ?>')"
                                                title="លុប"
                                                data-bs-toggle="tooltip">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="bi bi-inbox empty-icon text-muted opacity-50"></i>
                                    <h6 class="mt-3 mb-2 text-muted">មិនមានសិស្សទេ</h6>
                                    <p class="text-muted mb-3">សូមបន្ថែមសិស្សដំបូងដើម្បីចាប់ផ្តើម</p>
                                    <a href="<?php echo e(route('students.create')); ?>" class="btn btn-primary">
                                        <i class="bi bi-plus-circle me-1"></i> បន្ថែមសិស្សដំបូង
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            
            <?php if($students->hasPages()): ?>
            <div class="px-4 py-3 border-top bg-light">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                    <div class="text-muted small">
                        បង្ហាញ <?php echo e($students->firstItem()); ?> ដល់ <?php echo e($students->lastItem()); ?> 
                        នៃ <?php echo e($students->total()); ?> លទ្ធផល
                    </div>
                    <div class="pagination-wrapper">
                        <?php echo e($students->appends(request()->query())->links()); ?>

                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php $__env->startPush('styles'); ?>
<style>
    /* ===== Enhanced Styling ===== */
    .bg-gradient {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    }
    
    .bg-gradient-primary {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%) !important;
    }

    /* ===== Stat Icons — fixed size ===== */
    .stat-icon {
        font-size: 2rem;
        line-height: 1;
    }

    /* ===== Empty State Icon ===== */
    .empty-icon {
        font-size: 4rem;
        display: block;
    }

    /* ===== Student Photo Enhanced ===== */
    .student-photo {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        object-fit: cover;
        font-size: 0.875rem;
        transition: transform 0.2s ease;
    }

    .student-photo:hover {
        transform: scale(1.1);
    }

    /* ===== Card Enhancements ===== */
    .card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
    }

    /* ===== Table Enhancements ===== */
    .table thead th {
        font-weight: 600;
        font-size: 0.875rem;
        text-transform: none;
        letter-spacing: 0.025em;
        padding: 1rem 0.75rem;
    }

    .table tbody td {
        padding: 1rem 0.75rem;
        vertical-align: middle;
    }

    .table tbody tr:hover {
        background-color: rgba(102, 126, 234, 0.05);
    }

    /* ===== Badge Enhancements ===== */
    .badge {
        font-weight: 500;
        font-size: 0.75rem;
        padding: 0.375rem 0.75rem;
    }

    /* ===== Button Group Enhancements ===== */
    .btn-group .btn {
        transition: all 0.2s ease;
    }

    .btn-group .btn:hover {
        transform: translateY(-1px);
        z-index: 2;
    }

    /* ===== Pagination Wrapper ===== */
    .pagination-wrapper .pagination {
        margin-bottom: 0;
        gap: 4px;
    }

    .pagination-wrapper .page-item {
        margin: 0;
    }

    /* ===== Search Form Enhancements ===== */
    .form-control:focus,
    .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }

    /* ===== Responsive Improvements ===== */
    @media (max-width: 768px) {
        .stat-icon {
            font-size: 1.5rem;
        }
        
        .empty-icon {
            font-size: 3rem;
        }
        
        .student-photo {
            width: 35px;
            height: 35px;
        }
        
        .table thead th,
        .table tbody td {
            padding: 0.75rem 0.5rem;
            font-size: 0.875rem;
        }
        
        .btn-group .btn {
            padding: 0.25rem 0.5rem;
        }
    }

    /* ===== Dark Mode Enhancements ===== */
    [data-theme="dark"] .table tbody tr:hover {
        background-color: rgba(255,255,255,0.05);
    }

    [data-theme="dark"] .bg-light {
        background-color: rgba(255,255,255,0.05) !important;
    }

    [data-theme="dark"] .table-light {
        background-color: rgba(255,255,255,0.05) !important;
    }

    [data-theme="dark"] .border-light {
        border-color: rgba(255,255,255,0.1) !important;
    }

    [data-theme="dark"] .pagination-wrapper .page-link {
        background-color: var(--card-bg);
        border-color: var(--border-color);
        color: var(--text-color);
    }

    [data-theme="dark"] .pagination-wrapper .page-link:hover {
        background-color: rgba(255,255,255,0.1);
        border-color: #667eea;
        color: #667eea;
    }

    [data-theme="dark"] .pagination-wrapper .page-item.active .page-link {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-color: #667eea;
        color: white;
    }

    [data-theme="dark"] .pagination-wrapper .page-item.disabled .page-link {
        color: #6c757d;
        background-color: rgba(255,255,255,0.05);
        border-color: var(--border-color);
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    // Initialize tooltips
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Testing_code\resources\views/students/index.blade.php ENDPATH**/ ?>