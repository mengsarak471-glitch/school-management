
<?php $__env->startSection('content'); ?>
<div class="container-fluid px-0">
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h4 class="mb-0 page-title"><i class="bi bi-book-fill me-2 text-primary"></i>មុខវិជ្ជា</h4>
            <small class="text-muted">គ្រប់គ្រងមុខវិជ្ជានៃសាលា</small>
        </div>
        <a href="<?php echo e(route('subjects.create')); ?>" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>បន្ថែមមុខវិជ្ជា
        </a>
    </div>

    
    <div class="card mb-4">
        <div class="card-body py-3">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-12 col-md-4">
                    <input type="text" name="search" class="form-control form-control-sm"
                           placeholder="ស្វែងរកមុខវិជ្ជា..." value="<?php echo e(request('search')); ?>">
                </div>
                <div class="col-6 col-md-3">
                    <select name="classroom_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">-- ថ្នាក់ទាំងអស់ --</option>
                        <?php $__currentLoopData = $classrooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cls): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($cls->id); ?>" <?php echo e(request('classroom_id')==$cls->id?'selected':''); ?>>
                                <?php echo e($cls->grade); ?> - <?php echo e($cls->name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <select name="type" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">-- ប្រភេទ --</option>
                        <option value="core"     <?php echo e(request('type')=='core'     ?'selected':''); ?>>មូលដ្ឋាន</option>
                        <option value="elective" <?php echo e(request('type')=='elective' ?'selected':''); ?>>ជ្រើស</option>
                        <option value="activity" <?php echo e(request('type')=='activity' ?'selected':''); ?>>សកម្មភាព</option>
                    </select>
                </div>
                <div class="col-12 col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-sm btn-primary flex-fill"><i class="bi bi-search me-1"></i>ស្វែងរក</button>
                    <a href="<?php echo e(route('subjects.index')); ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    
    <?php if($subjects->count() > 0): ?>
    <div class="row g-3 mb-4">
        <?php $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subject): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card h-100" style="border-left: 4px solid <?php echo e($subject->color); ?>;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <span class="badge" style="background:<?php echo e($subject->color); ?>20; color:<?php echo e($subject->color); ?>; border:1px solid <?php echo e($subject->color); ?>40; font-size:0.75rem;">
                                <?php echo e($subject->code); ?>

                            </span>
                            <span class="badge bg-<?php echo e($subject->type_color); ?> bg-opacity-10 text-<?php echo e($subject->type_color); ?> ms-1" style="font-size:0.72rem;">
                                <?php echo e($subject->type_label); ?>

                            </span>
                        </div>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="dropdown"
                                    style="width:28px;height:28px;padding:0;">
                                <i class="bi bi-three-dots-vertical" style="font-size:0.8rem;"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="<?php echo e(route('subjects.show', $subject)); ?>"><i class="bi bi-eye me-2"></i>មើល</a></li>
                                <li><a class="dropdown-item" href="<?php echo e(route('subjects.edit', $subject)); ?>"><i class="bi bi-pencil me-2"></i>កែប្រែ</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="<?php echo e(route('subjects.destroy', $subject)); ?>" method="POST">
                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="dropdown-item text-danger"
                                                onclick="return confirm('លុបមុខវិជ្ជានេះ?')">
                                            <i class="bi bi-trash me-2"></i>លុប
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <h6 class="fw-bold mb-1"><?php echo e($subject->name); ?></h6>
                    <?php if($subject->name_en): ?>
                        <small class="text-muted d-block mb-2"><?php echo e($subject->name_en); ?></small>
                    <?php endif; ?>

                    <div class="d-flex gap-3 mt-2" style="font-size:0.8rem; color:var(--muted-color);">
                        <span><i class="bi bi-award me-1"></i><?php echo e($subject->credits); ?> ក្រេឌីត</span>
                        <span><i class="bi bi-pencil-square me-1"></i><?php echo e($subject->exams_count); ?> ប្រឡង</span>
                        <span><i class="bi bi-journal me-1"></i><?php echo e($subject->assignments_count); ?> ផ្ទះការ</span>
                    </div>

                    <?php if($subject->classroom): ?>
                        <div class="mt-2" style="font-size:0.8rem;">
                            <i class="bi bi-door-open me-1 text-muted"></i>
                            <?php echo e($subject->classroom->grade); ?> - <?php echo e($subject->classroom->name); ?>

                        </div>
                    <?php endif; ?>
                </div>
                <div class="card-footer py-2 d-flex gap-2">
                    <a href="<?php echo e(route('exams.index', ['subject_id'=>$subject->id])); ?>" class="btn btn-xs btn-outline-warning" style="font-size:0.75rem; padding:3px 8px;">
                        <i class="bi bi-pencil-square me-1"></i>ប្រឡង
                    </a>
                    <a href="<?php echo e(route('assignments.index', ['subject_id'=>$subject->id])); ?>" class="btn btn-xs btn-outline-info" style="font-size:0.75rem; padding:3px 8px;">
                        <i class="bi bi-journal me-1"></i>ផ្ទះការ
                    </a>
                    <a href="<?php echo e(route('grades.enter', ['subject_id'=>$subject->id])); ?>" class="btn btn-xs btn-outline-success" style="font-size:0.75rem; padding:3px 8px;">
                        <i class="bi bi-award me-1"></i>ពិន្ទុ
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php echo e($subjects->links()); ?>

    <?php else: ?>
    <div class="card"><div class="card-body text-center py-5">
        <i class="bi bi-book empty-icon text-muted opacity-25 mb-3"></i>
        <h5 class="text-muted">មិនទាន់មានមុខវិជ្ជា</h5>
        <a href="<?php echo e(route('subjects.create')); ?>" class="btn btn-primary mt-2"><i class="bi bi-plus me-1"></i>បន្ថែមមុខវិជ្ជា</a>
    </div></div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Testing_code\resources\views/academic/subjects/index.blade.php ENDPATH**/ ?>