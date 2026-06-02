
<?php $__env->startSection('content'); ?>
<div class="container-fluid px-0">
    <div class="d-flex align-items-center gap-3 mb-4 flex-wrap">
        <a href="<?php echo e(route('exams.index')); ?>" class="btn btn-sm btn-outline-secondary btn-back"><i class="bi bi-arrow-left"></i></a>
        <div class="flex-fill">
            <h4 class="mb-0 page-title"><?php echo e($exam->title); ?></h4>
            <small class="text-muted"><?php echo e($exam->subject?->name); ?> · <?php echo e($exam->classroom?->grade); ?> · <?php echo e($exam->exam_date?->format('d/m/Y')); ?></small>
        </div>
        <span class="badge bg-<?php echo e($exam->type_color); ?> fs-6"><?php echo e($exam->type_label); ?></span>
    </div>

    
    <div class="row g-3 mb-4">
        <?php $items = [['label'=>'សិស្សសរុប','val'=>$stats['total'],'icon'=>'people','color'=>'primary'],
                       ['label'=>'បានវាយតម្លៃ','val'=>$stats['graded'],'icon'=>'check-circle','color'=>'success'],
                       ['label'=>'មធ្យមភាគ','val'=>$stats['average'],'icon'=>'calculator','color'=>'info'],
                       ['label'=>'អត្រាឆ្លង','val'=>$stats['pass_rate'].'%','icon'=>'award','color'=>'warning'],
                       ['label'=>'ខ្ពស់បំផុត','val'=>$stats['highest'],'icon'=>'arrow-up-circle','color'=>'success'],
                       ['label'=>'ទាបបំផុត','val'=>$stats['lowest'],'icon'=>'arrow-down-circle','color'=>'danger']]; ?>
        <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-6 col-md-2">
            <div class="card stat-card <?php echo e($item['color']); ?> text-center">
                <div class="card-body py-3">
                    <i class="bi bi-<?php echo e($item['icon']); ?> text-<?php echo e($item['color']); ?> stat-icon mb-1"></i>
                    <h4 class="mb-0 fw-bold text-<?php echo e($item['color']); ?>"><?php echo e($item['val']); ?></h4>
                    <small class="text-muted"><?php echo e($item['label']); ?></small>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    
    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
            <strong><i class="bi bi-list-check me-2"></i>ការវាយតម្លៃពិន្ទុ</strong>
            <span class="badge bg-secondary">ពិន្ទុសរុប: <?php echo e($exam->total_marks); ?> | ឆ្លង: <?php echo e($exam->passing_marks); ?></span>
        </div>
        <form action="<?php echo e(route('exams.results.save', $exam)); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>រូប</th>
                            <th>ឈ្មោះ / លេខ</th>
                            <th style="width:120px;">ពិន្ទុ / <?php echo e($exam->total_marks); ?></th>
                            <th style="width:70px;" class="text-center">អវត្តមាន</th>
                            <th style="width:80px;" class="text-center">Grade</th>
                            <th>កំណត់ចំណាំ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php $result = $existingResults->get($student->id); ?>
                        <tr id="row-<?php echo e($student->id); ?>">
                            <td class="text-muted"><?php echo e($i+1); ?></td>
                            <td>
                                <?php if($student->photo): ?>
                                    <img src="<?php echo e(asset('storage/'.$student->photo)); ?>" style="width:32px;height:32px;border-radius:50%;object-fit:cover;" alt="">
                                <?php else: ?>
                                    <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#667eea,#764ba2);color:white;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:0.8rem;"><?php echo e(mb_substr($student->name,0,1)); ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="fw-semibold" style="font-size:0.875rem;"><?php echo e($student->name); ?></div>
                                <small class="text-muted"><?php echo e($student->student_id); ?></small>
                                <input type="hidden" name="results[<?php echo e($i); ?>][student_id]" value="<?php echo e($student->id); ?>">
                            </td>
                            <td>
                                <input type="number" name="results[<?php echo e($i); ?>][marks_obtained]"
                                       class="form-control form-control-sm marks-input"
                                       data-student="<?php echo e($student->id); ?>"
                                       data-total="<?php echo e($exam->total_marks); ?>"
                                       value="<?php echo e($result?->marks_obtained); ?>"
                                       min="0" max="<?php echo e($exam->total_marks); ?>" step="0.5"
                                       style="width:90px;">
                            </td>
                            <td class="text-center">
                                <input type="checkbox" name="results[<?php echo e($i); ?>][is_absent]" value="1"
                                       class="form-check-input absent-check" data-student="<?php echo e($student->id); ?>"
                                       <?php echo e($result?->is_absent ? 'checked' : ''); ?>>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-secondary grade-badge" id="grade-<?php echo e($student->id); ?>">
                                    <?php echo e($result?->grade ?? '—'); ?>

                                </span>
                            </td>
                            <td>
                                <input type="text" name="results[<?php echo e($i); ?>][remarks]"
                                       class="form-control form-control-sm"
                                       value="<?php echo e($result?->remarks); ?>"
                                       placeholder="កំណត់ចំណាំ...">
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
            <div class="card-footer d-flex justify-content-end gap-2 py-3">
                <a href="<?php echo e(route('exams.index')); ?>" class="btn btn-outline-secondary">បោះបង់</a>
                <button type="submit" class="btn btn-success px-4">
                    <i class="bi bi-save me-2"></i>រក្សាទុកពិន្ទុ
                </button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
const gradeColors = {A:'success','B+':'primary',B:'primary','C+':'warning',C:'warning',D:'secondary',F:'danger'};
const passing = <?php echo e($exam->passing_marks); ?>;
const total   = <?php echo e($exam->total_marks); ?>;

function calcGrade(marks, totalMarks) {
    if (marks === '' || marks === null) return '—';
    const pct = (marks / totalMarks) * 100;
    if (pct >= 90) return 'A';
    if (pct >= 80) return 'B+';
    if (pct >= 70) return 'B';
    if (pct >= 65) return 'C+';
    if (pct >= 50) return 'C';
    if (pct >= 40) return 'D';
    return 'F';
}

document.querySelectorAll('.marks-input').forEach(input => {
    input.addEventListener('input', function() {
        const sid   = this.dataset.student;
        const grade = calcGrade(this.value, this.dataset.total);
        const badge = document.getElementById('grade-' + sid);
        badge.textContent = grade;
        badge.className = 'badge bg-' + (gradeColors[grade] || 'secondary') + ' grade-badge';
    });
    // Init on load
    if (input.value) input.dispatchEvent(new Event('input'));
});

document.querySelectorAll('.absent-check').forEach(cb => {
    cb.addEventListener('change', function() {
        const sid   = this.dataset.student;
        const input = document.querySelector('.marks-input[data-student="' + sid + '"]');
        input.disabled = this.checked;
        if (this.checked) { input.value = ''; }
        const badge = document.getElementById('grade-' + sid);
        badge.textContent = this.checked ? 'អវត្' : '—';
        badge.className   = this.checked ? 'badge bg-danger grade-badge' : 'badge bg-secondary grade-badge';
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Testing_code\resources\views/academic/exams/show.blade.php ENDPATH**/ ?>