
<?php $__env->startSection('content'); ?>
<div class="container-fluid px-0">
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h4 class="mb-0 page-title"><i class="bi bi-award-fill me-2 text-success"></i>របាយការណ៍ពិន្ទុ</h4>
            <small class="text-muted">ពិន្ទុសំណើរគ្រប់មុខវិជ្ជា</small>
        </div>
        <div class="d-flex gap-2">
            <a href="<?php echo e(route('grades.enter')); ?>" class="btn btn-success btn-sm"><i class="bi bi-plus me-1"></i>បញ្ចូលពិន្ទុ</a>
            <a href="<?php echo e(route('grades.analytics')); ?>" class="btn btn-outline-primary btn-sm"><i class="bi bi-graph-up me-1"></i>ការវិភាគ</a>
        </div>
    </div>

    
    <div class="card mb-4">
        <div class="card-body py-3">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-6 col-md-3">
                    <label class="form-label fw-semibold mb-1">ឆមាស</label>
                    <select name="period" class="form-select form-select-sm" onchange="this.form.submit()">
                        <?php $__currentLoopData = $periods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val=>$lbl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($val); ?>" <?php echo e($period==$val?'selected':''); ?>><?php echo e($lbl); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label fw-semibold mb-1">ថ្នាក់</label>
                    <select name="classroom_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">-- ថ្នាក់ទាំងអស់ --</option>
                        <?php $__currentLoopData = $classrooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cls): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($cls->id); ?>" <?php echo e($classroomId==$cls->id?'selected':''); ?>><?php echo e($cls->grade); ?> - <?php echo e($cls->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
            </form>
        </div>
    </div>

    <?php if($students->count() > 0): ?>
    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
            <strong><i class="bi bi-table me-2"></i>ពិន្ទុ — <?php echo e($periods[$period] ?? $period); ?></strong>
            <span class="badge bg-secondary"><?php echo e($students->count()); ?> នាក់</span>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-sm mb-0" style="min-width:600px;">
                <thead>
                    <tr>
                        <th class="sticky-col" style="min-width:150px;">សិស្ស</th>
                        <?php $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <th class="text-center" style="min-width:90px; font-size:0.78rem;">
                                <div><?php echo e($sub->name); ?></div>
                                <div style="font-size:0.7rem; color:var(--muted-color);"><?php echo e($sub->credits); ?>ក្រ</div>
                            </th>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <th class="text-center" style="min-width:80px;">GPA</th>
                        <th class="text-center" style="min-width:70px;">Grade</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $scores = [];
                        foreach($subjects as $sub) {
                            $g = $pivot[$student->id][$sub->id] ?? null;
                            if($g && $g->score !== null) $scores[] = $g->score;
                        }
                        $gpa = count($scores) > 0 ? round(array_sum($scores)/count($scores), 1) : null;
                        $overallGrade = $gpa !== null ? \App\Models\Grade::letterGrade($gpa) : null;
                        $gc = ['A'=>'success','B+'=>'primary','B'=>'primary','C+'=>'warning','C'=>'warning','D'=>'secondary','F'=>'danger'];
                    ?>
                    <tr>
                        <td class="sticky-col">
                            <div class="fw-semibold" style="font-size:0.82rem;"><?php echo e($student->name); ?></div>
                            <small class="text-muted"><?php echo e($student->student_id); ?></small>
                        </td>
                        <?php $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php $g = $pivot[$student->id][$sub->id] ?? null; ?>
                        <td class="text-center p-1">
                            <?php if($g && $g->score !== null): ?>
                                <div class="fw-semibold" style="font-size:0.85rem;"><?php echo e($g->score); ?></div>
                                <span class="badge bg-<?php echo e($gc[$g->grade] ?? 'secondary'); ?>" style="font-size:0.68rem;"><?php echo e($g->grade); ?></span>
                            <?php else: ?>
                                <span class="text-muted" style="font-size:0.8rem;">—</span>
                            <?php endif; ?>
                        </td>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <td class="text-center fw-bold <?php echo e($gpa >= 80 ? 'text-success' : ($gpa >= 50 ? 'text-warning' : 'text-danger')); ?>" style="font-size:0.9rem;">
                            <?php echo e($gpa ?? '—'); ?>

                        </td>
                        <td class="text-center">
                            <?php if($overallGrade): ?>
                                <span class="badge bg-<?php echo e($gc[$overallGrade] ?? 'secondary'); ?>"><?php echo e($overallGrade); ?></span>
                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php else: ?>
    <div class="card"><div class="card-body text-center py-5">
        <i class="bi bi-award empty-icon text-muted opacity-25 mb-3"></i>
        <h5 class="text-muted">មិនទាន់មានទិន្នន័យពិន្ទុ</h5>
        <a href="<?php echo e(route('grades.enter')); ?>" class="btn btn-success mt-2"><i class="bi bi-plus me-1"></i>បញ្ចូលពិន្ទុ</a>
    </div></div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('styles'); ?>
<style>
    .sticky-col { position:sticky; left:0; background:var(--card-bg); z-index:2; border-right:2px solid var(--border-color)!important; }
</style>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Testing_code\resources\views/academic/grades/index.blade.php ENDPATH**/ ?>