
<?php $__env->startSection('content'); ?>
<div class="container-fluid px-0">
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h4 class="mb-0 page-title"><i class="bi bi-journal-text me-2 text-info"></i>ផ្ទះការ / Assignments</h4>
            <small class="text-muted">គ្រប់គ្រងផ្ទះការ និងលំហាត់</small>
        </div>
        <a href="<?php echo e(route('assignments.create')); ?>" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>បន្ថែមផ្ទះការ
        </a>
    </div>

    
    <div class="card mb-4">
        <div class="card-body py-3">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-6 col-md-3">
                    <select name="classroom_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">-- ថ្នាក់ --</option>
                        <?php $__currentLoopData = $classrooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cls): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($cls->id); ?>" <?php echo e(request('classroom_id')==$cls->id?'selected':''); ?>><?php echo e($cls->grade); ?> - <?php echo e($cls->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <select name="subject_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">-- មុខវិជ្ជា --</option>
                        <?php $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($s->id); ?>" <?php echo e(request('subject_id')==$s->id?'selected':''); ?>><?php echo e($s->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">-- ស្ថានភាព --</option>
                        <option value="active"  <?php echo e(request('status')=='active'  ?'selected':''); ?>>សកម្ម</option>
                        <option value="graded"  <?php echo e(request('status')=='graded'  ?'selected':''); ?>>បានវាយតម្លៃ</option>
                        <option value="closed"  <?php echo e(request('status')=='closed'  ?'selected':''); ?>>បិទ</option>
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <a href="<?php echo e(route('assignments.index')); ?>" class="btn btn-sm btn-outline-secondary w-100">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <?php if($assignments->count() > 0): ?>
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>ផ្ទះការ</th>
                        <th>មុខវិជ្ជា</th>
                        <th>ថ្នាក់</th>
                        <th>ថ្ងៃផ្ដល់</th>
                        <th>ថ្ងៃកំណត់</th>
                        <th class="text-center">ពិន្ទុ</th>
                        <th class="text-center">ស្ថានភាព</th>
                        <th class="text-center">សកម្មភាព</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $assignments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td>
                            <div class="fw-semibold"><?php echo e($a->title); ?></div>
                            <small class="text-muted"><?php echo e($a->submissions_count); ?> ករណី</small>
                        </td>
                        <td style="font-size:0.875rem;"><?php echo e($a->subject?->name ?? '—'); ?></td>
                        <td style="font-size:0.875rem;"><?php echo e($a->classroom?->grade ?? '—'); ?></td>
                        <td style="font-size:0.875rem;"><?php echo e($a->assigned_date?->format('d/m/Y')); ?></td>
                        <td>
                            <span style="font-size:0.875rem;" class="<?php echo e($a->is_overdue ? 'text-danger fw-semibold' : ''); ?>">
                                <?php echo e($a->due_date?->format('d/m/Y')); ?>

                                <?php if($a->is_overdue): ?><i class="bi bi-exclamation-triangle-fill ms-1"></i><?php endif; ?>
                            </span>
                        </td>
                        <td class="text-center" style="font-size:0.875rem;"><?php echo e($a->total_marks); ?></td>
                        <td class="text-center">
                            <?php $sc = ['active'=>'success','closed'=>'secondary','graded'=>'primary'];
                                 $sl = ['active'=>'សកម្ម','closed'=>'បិទ','graded'=>'វាយតម្លៃ'];?>
                            <span class="badge bg-<?php echo e($sc[$a->status] ?? 'secondary'); ?>"><?php echo e($sl[$a->status] ?? $a->status); ?></span>
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <a href="<?php echo e(route('assignments.show', $a)); ?>" class="btn btn-outline-primary"><i class="bi bi-eye"></i></a>
                                <a href="<?php echo e(route('assignments.edit', $a)); ?>" class="btn btn-outline-warning"><i class="bi bi-pencil"></i></a>
                                <form action="<?php echo e(route('assignments.destroy', $a)); ?>" method="POST" class="d-inline">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button class="btn btn-outline-danger" onclick="return confirm('លុបផ្ទះការនេះ?')"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <?php if($assignments->hasPages()): ?><div class="card-footer"><?php echo e($assignments->links()); ?></div><?php endif; ?>
    </div>
    <?php else: ?>
    <div class="card"><div class="card-body text-center py-5">
        <i class="bi bi-journal empty-icon text-muted opacity-25 mb-3"></i>
        <h5 class="text-muted">មិនទាន់មានផ្ទះការ</h5>
        <a href="<?php echo e(route('assignments.create')); ?>" class="btn btn-primary mt-2"><i class="bi bi-plus me-1"></i>បន្ថែមផ្ទះការ</a>
    </div></div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Testing_code\resources\views/academic/assignments/index.blade.php ENDPATH**/ ?>