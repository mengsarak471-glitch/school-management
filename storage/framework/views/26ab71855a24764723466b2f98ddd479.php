
<?php $__env->startSection('content'); ?>
<div class="container-fluid px-0">
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h4 class="mb-0 page-title"><i class="bi bi-pencil-square me-2 text-warning"></i>ការប្រឡង</h4>
            <small class="text-muted">គ្រប់គ្រងការប្រឡង និងតេស្ត</small>
        </div>
        <a href="<?php echo e(route('exams.create')); ?>" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>បង្កើតការប្រឡង
        </a>
    </div>

    
    <div class="card mb-4">
        <div class="card-body py-3">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-6 col-md-3">
                    <select name="classroom_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">-- ថ្នាក់ --</option>
                        <?php $__currentLoopData = $classrooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cls): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($cls->id); ?>" <?php echo e(request('classroom_id')==$cls->id?'selected':''); ?>>
                                <?php echo e($cls->grade); ?> - <?php echo e($cls->name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <select name="subject_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">-- មុខវិជ្ជា --</option>
                        <?php $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($sub->id); ?>" <?php echo e(request('subject_id')==$sub->id?'selected':''); ?>><?php echo e($sub->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <select name="type" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">-- ប្រភេទ --</option>
                        <option value="quiz"       <?php echo e(request('type')=='quiz'       ?'selected':''); ?>>តេស្ត</option>
                        <option value="midterm"    <?php echo e(request('type')=='midterm'    ?'selected':''); ?>>វគ្គកណ្ដាល</option>
                        <option value="final"      <?php echo e(request('type')=='final'      ?'selected':''); ?>>ចុងឆមាស</option>
                        <option value="practical"  <?php echo e(request('type')=='practical'  ?'selected':''); ?>>អនុវត្ត</option>
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">-- ស្ថានភាព --</option>
                        <option value="scheduled"  <?php echo e(request('status')=='scheduled'  ?'selected':''); ?>>រង់ចាំ</option>
                        <option value="completed"  <?php echo e(request('status')=='completed'  ?'selected':''); ?>>រួចរាល់</option>
                    </select>
                </div>
                <div class="col-12 col-md-2">
                    <a href="<?php echo e(route('exams.index')); ?>" class="btn btn-sm btn-outline-secondary w-100">Reset</a>
                </div>
            </form>
        </div>
    </div>

    
    <?php if($exams->count() > 0): ?>
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>ការប្រឡង</th>
                        <th>ប្រភេទ</th>
                        <th>មុខវិជ្ជា</th>
                        <th>ថ្នាក់</th>
                        <th>ថ្ងៃប្រឡង</th>
                        <th class="text-center">ពិន្ទុ</th>
                        <th class="text-center">ស្ថានភាព</th>
                        <th class="text-center">សកម្មភាព</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $exams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $exam): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td>
                            <div class="fw-semibold"><?php echo e($exam->title); ?></div>
                            <small class="text-muted"><?php echo e($exam->results_count); ?> ករណី</small>
                        </td>
                        <td>
                            <span class="badge bg-<?php echo e($exam->type_color); ?> bg-opacity-15 text-<?php echo e($exam->type_color); ?>" style="font-size:0.75rem;">
                                <?php echo e($exam->type_label); ?>

                            </span>
                        </td>
                        <td style="font-size:0.875rem;"><?php echo e($exam->subject?->name ?? '—'); ?></td>
                        <td style="font-size:0.875rem;"><?php echo e($exam->classroom?->grade ?? '—'); ?></td>
                        <td style="font-size:0.875rem;"><?php echo e($exam->exam_date?->format('d/m/Y')); ?></td>
                        <td class="text-center" style="font-size:0.875rem;"><?php echo e($exam->total_marks); ?></td>
                        <td class="text-center">
                            <?php
                                $sColors = ['scheduled'=>'secondary','ongoing'=>'warning','completed'=>'success','cancelled'=>'danger'];
                                $sLabels = ['scheduled'=>'រង់ចាំ','ongoing'=>'កំពុងដំណើរ','completed'=>'រួចរាល់','cancelled'=>'បោះបង់'];
                            ?>
                            <span class="badge bg-<?php echo e($sColors[$exam->status] ?? 'secondary'); ?>">
                                <?php echo e($sLabels[$exam->status] ?? $exam->status); ?>

                            </span>
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <a href="<?php echo e(route('exams.show', $exam)); ?>" class="btn btn-outline-primary" title="មើល/ពិន្ទុ">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="<?php echo e(route('exams.edit', $exam)); ?>" class="btn btn-outline-warning" title="កែប្រែ">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="<?php echo e(route('exams.destroy', $exam)); ?>" method="POST" class="d-inline">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-outline-danger" title="លុប"
                                            onclick="return confirm('លុបការប្រឡងនេះ?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <?php if($exams->hasPages()): ?>
        <div class="card-footer"><?php echo e($exams->links()); ?></div>
        <?php endif; ?>
    </div>
    <?php else: ?>
    <div class="card"><div class="card-body text-center py-5">
        <i class="bi bi-pencil-square empty-icon text-muted opacity-25 mb-3"></i>
        <h5 class="text-muted">មិនទាន់មានការប្រឡង</h5>
        <a href="<?php echo e(route('exams.create')); ?>" class="btn btn-primary mt-2"><i class="bi bi-plus me-1"></i>បង្កើតការប្រឡង</a>
    </div></div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Testing_code\resources\views/academic/exams/index.blade.php ENDPATH**/ ?>