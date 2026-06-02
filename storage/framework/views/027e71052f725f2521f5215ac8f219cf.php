

<?php $__env->startSection('content'); ?>
<?php
    $monthNames = [
        1=>'មករា',2=>'កុម្ភៈ',3=>'មីនា',4=>'មេសា',
        5=>'ឧសភា',6=>'មិថុនា',7=>'កក្កដា',8=>'សីហា',
        9=>'កញ្ញា',10=>'តុលា',11=>'វិច្ឆិកា',12=>'ធ្នូ'
    ];
    $prevMonth = $month == 1 ? 12 : $month - 1;
    $prevYear  = $month == 1 ? $year - 1 : $year;
    $nextMonth = $month == 12 ? 1 : $month + 1;
    $nextYear  = $month == 12 ? $year + 1 : $year;
?>

<div class="container-fluid px-0">

    
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h4 class="mb-0 page-title">
                <i class="bi bi-calendar3 me-2 text-primary"></i>វត្តមានប្រចាំខែ
            </h4>
            <small class="text-muted"><?php echo e($monthNames[$month]); ?> <?php echo e($year); ?></small>
        </div>
        <a href="<?php echo e(route('attendance.index')); ?>" class="btn btn-sm btn-primary">
            <i class="bi bi-calendar-check me-1"></i>កត់វត្តមានថ្ងៃនេះ
        </a>
    </div>

    
    <div class="card mb-4">
        <div class="card-body py-3">
            <form method="GET" action="<?php echo e(route('attendance.monthly')); ?>" id="filterForm">
                <div class="row g-3 align-items-end">
                    <div class="col-6 col-md-2">
                        <label class="form-label fw-semibold mb-1">ខែ</label>
                        <select name="month" class="form-select" onchange="this.form.submit()">
                            <?php $__currentLoopData = $monthNames; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m => $mName): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($m); ?>" <?php echo e($m == $month ? 'selected' : ''); ?>><?php echo e($mName); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-6 col-md-2">
                        <label class="form-label fw-semibold mb-1">ឆ្នាំ</label>
                        <select name="year" class="form-select" onchange="this.form.submit()">
                            <?php for($y = now()->year; $y >= now()->year - 3; $y--): ?>
                                <option value="<?php echo e($y); ?>" <?php echo e($y == $year ? 'selected' : ''); ?>><?php echo e($y); ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label fw-semibold mb-1">ថ្នាក់រៀន</label>
                        <select name="classroom_id" class="form-select" onchange="this.form.submit()">
                            <option value="">-- សិស្សទាំងអស់ --</option>
                            <?php $__currentLoopData = $classrooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cls): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($cls->id); ?>" <?php echo e($classroomId == $cls->id ? 'selected' : ''); ?>>
                                    <?php echo e($cls->grade); ?> - <?php echo e($cls->name); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    
                    <div class="col-12 col-md-4 d-flex gap-2 justify-content-md-end">
                        <a href="<?php echo e(route('attendance.monthly', ['month'=>$prevMonth,'year'=>$prevYear,'classroom_id'=>$classroomId])); ?>"
                           class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-chevron-left"></i> <?php echo e($monthNames[$prevMonth]); ?>

                        </a>
                        <a href="<?php echo e(route('attendance.monthly', ['month'=>now()->month,'year'=>now()->year,'classroom_id'=>$classroomId])); ?>"
                           class="btn btn-outline-primary btn-sm">ខែនេះ</a>
                        <a href="<?php echo e(route('attendance.monthly', ['month'=>$nextMonth,'year'=>$nextYear,'classroom_id'=>$classroomId])); ?>"
                           class="btn btn-outline-secondary btn-sm">
                            <?php echo e($monthNames[$nextMonth]); ?> <i class="bi bi-chevron-right"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    
    <div class="d-flex gap-3 mb-3 flex-wrap">
        <span class="d-flex align-items-center gap-1">
            <span class="legend-dot bg-success"></span><small>Present</small>
        </span>
        <span class="d-flex align-items-center gap-1">
            <span class="legend-dot bg-danger"></span><small>Absent</small>
        </span>
        <span class="d-flex align-items-center gap-1">
            <span class="legend-dot bg-warning"></span><small>Late</small>
        </span>
        <span class="d-flex align-items-center gap-1">
            <span class="legend-dot bg-secondary opacity-25"></span><small>មិនទាន់កត់</small>
        </span>
    </div>

    
    <?php if($students->count() > 0): ?>
    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
            <strong><i class="bi bi-table me-2"></i><?php echo e($monthNames[$month]); ?> <?php echo e($year); ?></strong>
            <span class="badge bg-light text-dark"><?php echo e($students->count()); ?> នាក់</span>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-sm mb-0" id="monthlyTable">
                <thead>
                    
                    <tr>
                        <th class="sticky-col" style="min-width:160px;">ឈ្មោះសិស្ស</th>
                        <?php for($d = 1; $d <= $daysInMonth; $d++): ?>
                        <?php
                            $dayDate   = \Carbon\Carbon::create($year, $month, $d);
                            $isWeekend = $dayDate->isWeekend();
                            $isToday   = $dayDate->isToday();
                        ?>
                        <th class="text-center day-header <?php echo e($isWeekend ? 'weekend' : ''); ?> <?php echo e($isToday ? 'today-col' : ''); ?>"
                            style="min-width:38px; padding:4px 2px;">
                            <div style="font-size:0.7rem; color:var(--muted-color);">
                                <?php echo e($dayDate->locale('en')->shortDayName); ?>

                            </div>
                            <div style="font-size:0.85rem; font-weight:700;"><?php echo e($d); ?></div>
                        </th>
                        <?php endfor; ?>
                        <th class="text-center" style="min-width:55px; background:var(--table-head-bg);">P</th>
                        <th class="text-center" style="min-width:55px; background:var(--table-head-bg);">A</th>
                        <th class="text-center" style="min-width:55px; background:var(--table-head-bg);">L</th>
                        <th class="text-center" style="min-width:65px; background:var(--table-head-bg);">%</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $sum     = $studentSummary[$student->id] ?? ['present'=>0,'absent'=>0,'late'=>0];
                        $marked  = $sum['present'] + $sum['absent'];
                        $pct     = $marked > 0 ? round(($sum['present'] / $marked) * 100) : 0;
                        $pctColor = $pct >= 80 ? 'success' : ($pct >= 60 ? 'warning' : 'danger');
                    ?>
                    <tr>
                        
                        <td class="sticky-col">
                            <div class="d-flex align-items-center gap-2">
                                <?php if($student->photo): ?>
                                    <img src="<?php echo e(asset('storage/'.$student->photo)); ?>"
                                         style="width:28px;height:28px;border-radius:50%;object-fit:cover;" alt="">
                                <?php else: ?>
                                    <div style="width:28px;height:28px;border-radius:50%;background:linear-gradient(135deg,#667eea,#764ba2);
                                                color:#fff;display:flex;align-items:center;justify-content:center;
                                                font-size:0.75rem;font-weight:700;flex-shrink:0;">
                                        <?php echo e(mb_substr($student->name, 0, 1)); ?>

                                    </div>
                                <?php endif; ?>
                                <div>
                                    <div style="font-size:0.8rem;font-weight:600;line-height:1.2;"><?php echo e($student->name); ?></div>
                                    <div style="font-size:0.7rem;color:var(--muted-color);"><?php echo e($student->student_id); ?></div>
                                </div>
                            </div>
                        </td>

                        
                        <?php for($d = 1; $d <= $daysInMonth; $d++): ?>
                        <?php
                            $dayDate   = \Carbon\Carbon::create($year, $month, $d);
                            $isWeekend = $dayDate->isWeekend();
                            $isToday   = $dayDate->isToday();
                            $isFuture  = $dayDate->isFuture();
                            $status    = $lookup[$student->id][$d] ?? null;
                        ?>
                        <td class="text-center p-0 day-cell
                                   <?php echo e($isWeekend ? 'weekend' : ''); ?>

                                   <?php echo e($isToday   ? 'today-col' : ''); ?>"
                            style="vertical-align:middle;">
                            <?php if($isFuture): ?>
                                <span class="day-dot dot-future"></span>
                            <?php elseif($isWeekend): ?>
                                <span style="font-size:0.65rem;color:var(--muted-color);">—</span>
                            <?php elseif($status === 'Present'): ?>
                                <a href="<?php echo e(route('attendance.index', ['date' => $dayDate->format('Y-m-d'), 'classroom_id' => $classroomId])); ?>"
                                   class="day-dot dot-present" title="Present"></a>
                            <?php elseif($status === 'Late'): ?>
                                <a href="<?php echo e(route('attendance.index', ['date' => $dayDate->format('Y-m-d'), 'classroom_id' => $classroomId])); ?>"
                                   class="day-dot dot-late" title="Late"></a>
                            <?php elseif($status === 'Absent'): ?>
                                <a href="<?php echo e(route('attendance.index', ['date' => $dayDate->format('Y-m-d'), 'classroom_id' => $classroomId])); ?>"
                                   class="day-dot dot-absent" title="Absent"></a>
                            <?php else: ?>
                                <a href="<?php echo e(route('attendance.index', ['date' => $dayDate->format('Y-m-d'), 'classroom_id' => $classroomId])); ?>"
                                   class="day-dot dot-empty" title="មិនទាន់កត់"></a>
                            <?php endif; ?>
                        </td>
                        <?php endfor; ?>

                        
                        <td class="text-center fw-bold text-success" style="font-size:0.85rem;"><?php echo e($sum['present']); ?></td>
                        <td class="text-center fw-bold text-danger"  style="font-size:0.85rem;"><?php echo e($sum['absent']); ?></td>
                        <td class="text-center fw-bold text-warning" style="font-size:0.85rem;"><?php echo e($sum['late']); ?></td>
                        <td class="text-center">
                            <span class="badge bg-<?php echo e($pctColor); ?>" style="font-size:0.75rem;"><?php echo e($pct); ?>%</span>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php else: ?>
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="bi bi-people empty-icon text-muted opacity-25 mb-3"></i>
            <h5 class="text-muted">មិនមានសិស្ស</h5>
            <p class="text-muted">សូមជ្រើសថ្នាក់ ឬ បន្ថែមសិស្ស</p>
        </div>
    </div>
    <?php endif; ?>

</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
    /* Legend dots */
    .legend-dot {
        display: inline-block;
        width: 12px; height: 12px;
        border-radius: 50%;
    }

    /* Day dots in calendar */
    .day-dot {
        display: inline-block;
        width: 20px; height: 20px;
        border-radius: 50%;
        cursor: pointer;
        transition: transform 0.15s;
    }
    .day-dot:hover { transform: scale(1.3); }

    .dot-present { background: #10b981; }
    .dot-absent  { background: #ef4444; }
    .dot-late    { background: #f59e0b; }
    .dot-empty   { background: #e5e7eb; border: 1px dashed #9ca3af; }
    .dot-future  { background: transparent; }

    /* Weekend columns */
    .weekend { background-color: rgba(0,0,0,0.02) !important; }
    [data-theme="dark"] .weekend { background-color: rgba(255,255,255,0.02) !important; }

    /* Today highlight */
    .today-col { background-color: rgba(59,130,246,0.08) !important; }

    /* Sticky first column */
    .sticky-col {
        position: sticky;
        left: 0;
        background: var(--card-bg);
        z-index: 2;
        border-right: 2px solid var(--border-color) !important;
    }

    /* Day header */
    .day-header { vertical-align: middle; }

    /* Day cell */
    .day-cell { height: 40px; }

    /* Table compact */
    #monthlyTable th, #monthlyTable td { padding: 4px 3px; }
</style>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Testing_code\resources\views/attendance/monthly.blade.php ENDPATH**/ ?>