
<?php $__env->startSection('content'); ?>
<div class="container-fluid px-0" style="max-width:700px;">
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="<?php echo e(route('exams.show', $exam)); ?>" class="btn btn-sm btn-outline-secondary btn-back"><i class="bi bi-arrow-left"></i></a>
        <h4 class="mb-0 page-title"><i class="bi bi-pencil me-2 text-warning"></i>កែប្រែការប្រឡង</h4>
    </div>
    <div class="card">
        <div class="card-header"><?php echo e($exam->title); ?></div>
        <div class="card-body">
            <form action="<?php echo e(route('exams.update', $exam)); ?>" method="POST">
                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold">ចំណងជើង <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" value="<?php echo e(old('title',$exam->title)); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">មុខវិជ្ជា</label>
                        <select name="subject_id" class="form-select" required>
                            <?php $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($s->id); ?>" <?php echo e(old('subject_id',$exam->subject_id)==$s->id?'selected':''); ?>><?php echo e($s->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">ថ្នាក់រៀន</label>
                        <select name="classroom_id" class="form-select" required>
                            <?php $__currentLoopData = $classrooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cls): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($cls->id); ?>" <?php echo e(old('classroom_id',$exam->classroom_id)==$cls->id?'selected':''); ?>>
                                    <?php echo e($cls->grade); ?> - <?php echo e($cls->name); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">ប្រភេទ</label>
                        <select name="type" class="form-select">
                            <?php $__currentLoopData = ['quiz'=>'តេស្ត','midterm'=>'វគ្គកណ្ដាល','final'=>'ចុងឆមាស','assignment'=>'លំហាត់','practical'=>'អនុវត្ត']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $lbl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($val); ?>" <?php echo e(old('type',$exam->type)==$val?'selected':''); ?>><?php echo e($lbl); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">ថ្ងៃប្រឡង</label>
                        <input type="date" name="exam_date" class="form-control" value="<?php echo e(old('exam_date',$exam->exam_date?->format('Y-m-d'))); ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">ស្ថានភាព</label>
                        <select name="status" class="form-select">
                            <?php $__currentLoopData = ['scheduled'=>'រង់ចាំ','ongoing'=>'កំពុង','completed'=>'រួចរាល់','cancelled'=>'បោះបង់']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $lbl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($val); ?>" <?php echo e(old('status',$exam->status)==$val?'selected':''); ?>><?php echo e($lbl); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">ពិន្ទុសរុប</label>
                        <input type="number" name="total_marks" class="form-control" value="<?php echo e(old('total_marks',$exam->total_marks)); ?>" min="1" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">ពិន្ទុឆ្លងកាត់</label>
                        <input type="number" name="passing_marks" class="form-control" value="<?php echo e(old('passing_marks',$exam->passing_marks)); ?>" min="0" required>
                    </div>
                    <div class="col-12 d-flex justify-content-end gap-2 pt-2">
                        <a href="<?php echo e(route('exams.show', $exam)); ?>" class="btn btn-outline-secondary px-4">បោះបង់</a>
                        <button type="submit" class="btn btn-warning px-5"><i class="bi bi-check me-1"></i>រក្សាទុក</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Testing_code\resources\views/academic/exams/edit.blade.php ENDPATH**/ ?>