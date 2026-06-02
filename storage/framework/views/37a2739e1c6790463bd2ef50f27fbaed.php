

<?php $__env->startSection('content'); ?>
<div class="container-fluid">

    
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="page-title mb-1">
                <i class="bi bi-speedometer2 me-2 text-primary"></i>ផ្ទាំងគ្រប់គ្រង
            </h2>
            <p class="text-muted mb-0 small">
                <i class="bi bi-calendar3 me-1"></i>
                <?php echo e(now()->locale('km')->translatedFormat('d F Y')); ?> - ទិន្នន័យសរុប និងស្ថិតិ
            </p>
        </div>
        <a href="<?php echo e(route('attendance.index')); ?>" class="btn btn-primary shadow-sm">
            <i class="bi bi-calendar-check me-1"></i> ចុះវត្តមានថ្ងៃនេះ
        </a>
    </div>

    
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card stat-card primary h-100 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1 small fw-semibold">សរុបសិស្ស</h6>
                            <h2 class="mb-0 fw-bold text-primary"><?php echo e($totalStudents); ?></h2>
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
            <div class="card stat-card info h-100 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1 small fw-semibold">សិស្សប្រុស</h6>
                            <h2 class="mb-0 fw-bold text-info"><?php echo e($maleStudents); ?></h2>
                            <small class="text-muted">នាក់</small>
                        </div>
                        <div class="stat-icon text-info opacity-75">
                            <i class="bi bi-gender-male"></i>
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
                            <h2 class="mb-0 fw-bold text-danger"><?php echo e($femaleStudents); ?></h2>
                            <small class="text-muted">នាក់</small>
                        </div>
                        <div class="stat-icon text-danger opacity-75">
                            <i class="bi bi-gender-female"></i>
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
                            <h6 class="text-muted mb-1 small fw-semibold">មកវត្តមានថ្ងៃនេះ</h6>
                            <h2 class="mb-0 fw-bold text-success"><?php echo e($presentToday); ?></h2>
                            <small class="text-muted">នាក់</small>
                        </div>
                        <div class="stat-icon text-success opacity-75">
                            <i class="bi bi-check-circle-fill"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card stat-card warning h-100 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1 small fw-semibold">អវត្តមានថ្ងៃនេះ</h6>
                            <h2 class="mb-0 fw-bold text-warning"><?php echo e($absentToday); ?></h2>
                            <small class="text-muted">នាក់</small>
                        </div>
                        <div class="stat-icon text-warning opacity-75">
                            <i class="bi bi-x-circle-fill"></i>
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
                            <h6 class="text-muted mb-1 small fw-semibold">យឺតថ្ងៃនេះ</h6>
                            <h2 class="mb-0 fw-bold text-danger"><?php echo e($lateToday); ?></h2>
                            <small class="text-muted">នាក់</small>
                        </div>
                        <div class="stat-icon text-danger opacity-75">
                            <i class="bi bi-clock-fill"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card stat-card primary h-100 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1 small fw-semibold">អត្រាវត្តមាន</h6>
                            <h2 class="mb-0 fw-bold text-primary"><?php echo e($attendancePercentage); ?>%</h2>
                            <small class="text-muted">ថ្ងៃនេះ</small>
                        </div>
                        <div class="stat-icon text-primary opacity-75">
                            <i class="bi bi-graph-up-arrow"></i>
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
                            <h6 class="text-muted mb-1 small fw-semibold">បន្ទប់រៀនសរុប</h6>
                            <h2 class="mb-0 fw-bold text-info"><?php echo e($totalClassrooms); ?></h2>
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

    
    <div class="row g-3 mb-4">
        
        <div class="col-lg-8">
            <div class="card h-100 shadow-sm">
                <div class="card-header bg-gradient d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 text-white">
                        <i class="bi bi-clock-history me-2"></i>កំណត់ត្រាវត្តមានថ្មីៗ
                    </h5>
                    <span class="badge bg-white text-primary"><?php echo e($recentAttendances->count()); ?> កំណត់ត្រា</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4 border-0">
                                        <i class="bi bi-hash me-1"></i>លេខសិស្ស
                                    </th>
                                    <th class="border-0">
                                        <i class="bi bi-person me-1"></i>ឈ្មោះសិស្ស
                                    </th>
                                    <th class="border-0">
                                        <i class="bi bi-calendar me-1"></i>ថ្ងៃខែ
                                    </th>
                                    <th class="border-0">
                                        <i class="bi bi-check-circle me-1"></i>ស្ថានភាព
                                    </th>
                                    <th class="border-0">
                                        <i class="bi bi-chat-text me-1"></i>កំណត់ចំណាំ
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $recentAttendances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attendance): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php $student = $attendance->student; ?>
                                <?php if(!$student): ?> <?php continue; ?> <?php endif; ?>
                                <tr class="border-bottom">
                                    <td class="ps-4">
                                        <code class="bg-light px-2 py-1 rounded"><?php echo e($student->student_id); ?></code>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php if($student->photo): ?>
                                                <img src="<?php echo e(asset('storage/' . $student->photo)); ?>"
                                                     alt="<?php echo e($student->name); ?>"
                                                     class="student-photo me-2 border border-2 border-light shadow-sm">
                                            <?php else: ?>
                                                <div class="student-photo d-flex align-items-center justify-content-center text-white fw-bold me-2"
                                                     style="background:linear-gradient(135deg,#667eea,#764ba2);">
                                                    <?php echo e(mb_substr($student->name, 0, 1)); ?>

                                                </div>
                                            <?php endif; ?>
                                            <div class="fw-semibold"><?php echo e($student->name); ?></div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="text-muted"><?php echo e($attendance->attendance_date->format('d/m/Y')); ?></span>
                                    </td>
                                    <td>
                                        <?php if($attendance->status == 'Present'): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">
                                                <i class="bi bi-check-circle me-1"></i>មកវត្តមាន
                                            </span>
                                        <?php elseif($attendance->status == 'Absent'): ?>
                                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25">
                                                <i class="bi bi-x-circle me-1"></i>អវត្តមាន
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25">
                                                <i class="bi bi-clock me-1"></i>យឺត
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-muted small"><?php echo e($attendance->note ?? '—'); ?></td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="bi bi-inbox empty-icon text-muted opacity-50"></i>
                                            <h6 class="mt-3 mb-2 text-muted">មិនមានកំណត់ត្រាវត្តមានទេ</h6>
                                            <p class="text-muted mb-3">សូមចុះវត្តមានដើម្បីមើលទិន្នន័យ</p>
                                            <a href="<?php echo e(route('attendance.index')); ?>" class="btn btn-primary btn-sm">
                                                <i class="bi bi-calendar-check me-1"></i> ចុះវត្តមាន
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="col-lg-4">
            <div class="card h-100 shadow-sm">
                <div class="card-header bg-gradient">
                    <h5 class="mb-0 text-white">
                        <i class="bi bi-door-open-fill me-2"></i>ស្ថិតិបន្ទប់រៀន
                        <span class="badge bg-white text-primary ms-2"><?php echo e($classroomStats->count()); ?> បន្ទប់</span>
                    </h5>
                </div>
                <div class="card-body">
                    <?php $__empty_1 = true; $__currentLoopData = $classroomStats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $classroom): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="classroom-stat-item mb-3 p-3 rounded border">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="flex-grow-1">
                                <div class="fw-semibold text-primary"><?php echo e($classroom->grade); ?> - <?php echo e($classroom->name); ?></div>
                                <?php if($classroom->room_number): ?>
                                    <small class="text-muted">
                                        <i class="bi bi-geo-alt me-1"></i>បន្ទប់: <?php echo e($classroom->room_number); ?>

                                    </small>
                                <?php endif; ?>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25">
                                    <?php echo e($classroom->students_count); ?> នាក់
                                </span>
                                <div class="small text-muted mt-1">
                                    <i class="bi bi-people me-1"></i><?php echo e($classroom->capacity); ?> អតិបរមា
                                </div>
                            </div>
                        </div>
                        
                        <?php
                            $percentage = $classroom->capacity > 0 ? round(($classroom->students_count / $classroom->capacity) * 100) : 0;
                            $progressColor = $percentage >= 90 ? 'danger' : ($percentage >= 70 ? 'warning' : 'success');
                        ?>
                        
                        <div class="mt-2">
                            <div class="d-flex justify-content-between mb-1">
                                <small class="text-muted">សមត្ថភាព</small>
                                <small class="text-muted"><?php echo e($percentage); ?>%</small>
                            </div>
                            <div class="progress" style="height: 6px;">
                                <div class="progress-bar bg-<?php echo e($progressColor); ?>" 
                                     style="width: <?php echo e($percentage); ?>%"></div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="text-center py-4">
                        <div class="text-muted">
                            <i class="bi bi-door-open empty-icon text-muted opacity-50"></i>
                            <h6 class="mt-3 mb-2 text-muted">មិនមានបន្ទប់រៀនទេ</h6>
                            <p class="text-muted mb-3">សូមបន្ថែមបន្ទប់រៀនដើម្បីចាប់ផ្តើម</p>
                            <a href="<?php echo e(route('classrooms.create')); ?>" class="btn btn-primary btn-sm">
                                <i class="bi bi-plus-circle me-1"></i> បន្ថែមបន្ទប់រៀន
                            </a>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if($classroomStats->count() > 0): ?>
                    <div class="d-grid mt-3">
                        <a href="<?php echo e(route('classrooms.index')); ?>" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-eye me-1"></i> មើលបន្ទប់រៀនទាំងអស់
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    
    <div class="row g-3">
        <div class="col-6 col-lg-3">
            <div class="card quick-action-card text-center h-100 shadow-sm">
                <div class="card-body d-flex flex-column align-items-center justify-content-center py-4">
                    <div class="quick-icon text-info mb-3">
                        <i class="bi bi-door-open-fill"></i>
                    </div>
                    <h6 class="fw-bold mb-1">គ្រប់គ្រងបន្ទប់រៀន</h6>
                    <p class="text-muted small mb-3 text-center">បន្ថែម កែប្រែ និងគ្រប់គ្រងបន្ទប់រៀន</p>
                    <a href="<?php echo e(route('classrooms.index')); ?>" class="btn btn-info btn-sm text-white">
                        <i class="bi bi-arrow-right me-1"></i>ទៅកាន់
                    </a>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card quick-action-card text-center h-100 shadow-sm">
                <div class="card-body d-flex flex-column align-items-center justify-content-center py-4">
                    <div class="quick-icon text-primary mb-3">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <h6 class="fw-bold mb-1">ចុះវត្តមាន</h6>
                    <p class="text-muted small mb-3 text-center">កត់ត្រាវត្តមានប្រចាំថ្ងៃ</p>
                    <a href="<?php echo e(route('attendance.index')); ?>" class="btn btn-primary btn-sm">
                        <i class="bi bi-arrow-right me-1"></i>ទៅកាន់
                    </a>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card quick-action-card text-center h-100 shadow-sm">
                <div class="card-body d-flex flex-column align-items-center justify-content-center py-4">
                    <div class="quick-icon text-success mb-3">
                        <i class="bi bi-person-plus"></i>
                    </div>
                    <h6 class="fw-bold mb-1">បន្ថែមសិស្ស</h6>
                    <p class="text-muted small mb-3 text-center">ចុះឈ្មោះសិស្សថ្មី</p>
                    <a href="<?php echo e(route('students.create')); ?>" class="btn btn-success btn-sm">
                        <i class="bi bi-arrow-right me-1"></i>ទៅកាន់
                    </a>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card quick-action-card text-center h-100 shadow-sm">
                <div class="card-body d-flex flex-column align-items-center justify-content-center py-4">
                    <div class="quick-icon text-warning mb-3">
                        <i class="bi bi-file-earmark-bar-graph"></i>
                    </div>
                    <h6 class="fw-bold mb-1">មើលរបាយការណ៍</h6>
                    <p class="text-muted small mb-3 text-center">បង្កើតរបាយការណ៍វត្តមាន</p>
                    <a href="<?php echo e(route('reports.index')); ?>" class="btn btn-warning btn-sm text-white">
                        <i class="bi bi-arrow-right me-1"></i>ទៅកាន់
                    </a>
                </div>
            </div>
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

    /* ===== Quick Action Icons — fixed size ===== */
    .quick-icon {
        font-size: 2.5rem;
        line-height: 1;
    }

    /* ===== Empty state ===== */
    .empty-icon {
        font-size: 3rem;
        display: block;
    }

    /* ===== Student Photo Enhanced ===== */
    .student-photo {
        width: 40px;
        height: 40px;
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

    /* ===== Classroom Stat Item ===== */
    .classroom-stat-item {
        transition: all 0.2s ease;
        border: 1px solid var(--border-color) !important;
    }

    .classroom-stat-item:hover {
        background-color: rgba(102, 126, 234, 0.05);
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    /* ===== Progress Bar ===== */
    .progress {
        border-radius: 3px;
        background-color: rgba(0,0,0,0.1);
    }

    .progress-bar {
        border-radius: 3px;
    }

    /* ===== Quick Action Card Hover ===== */
    .quick-action-card {
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .quick-action-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.12) !important;
    }

    /* ===== Responsive Improvements ===== */
    @media (max-width: 768px) {
        .stat-icon {
            font-size: 1.5rem;
        }
        
        .quick-icon {
            font-size: 2rem;
        }
        
        .empty-icon {
            font-size: 2.5rem;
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

    [data-theme="dark"] .classroom-stat-item {
        border-color: var(--border-color) !important;
        background-color: rgba(255,255,255,0.02);
    }

    [data-theme="dark"] .classroom-stat-item:hover {
        background-color: rgba(255,255,255,0.05);
    }

    [data-theme="dark"] .progress {
        background-color: rgba(255,255,255,0.1);
    }
</style>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Testing_code\resources\views/dashboard/index.blade.php ENDPATH**/ ?>