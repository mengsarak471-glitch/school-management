

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <h2 class="mb-4">Attendance Reports</h2>

    <div class="row">
        <!-- Daily Report -->
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="bi bi-calendar-day text-primary" style="font-size: 4rem;"></i>
                    <h4 class="mt-3">Daily Report</h4>
                    <p class="text-muted">View attendance for a specific day</p>
                    <form action="<?php echo e(route('reports.daily')); ?>" method="GET" class="mt-4">
                        <div class="mb-3">
                            <input type="date" 
                                   name="date" 
                                   class="form-control" 
                                   value="<?php echo e(today()->format('Y-m-d')); ?>" 
                                   required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-file-earmark-text"></i> Generate Report
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Weekly Report -->
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="bi bi-calendar-week text-success" style="font-size: 4rem;"></i>
                    <h4 class="mt-3">Weekly Report</h4>
                    <p class="text-muted">View attendance for a week</p>
                    <form action="<?php echo e(route('reports.weekly')); ?>" method="GET" class="mt-4">
                        <div class="mb-3">
                            <label class="form-label">Week Start Date</label>
                            <input type="date" 
                                   name="start_date" 
                                   class="form-control" 
                                   value="<?php echo e(now()->startOfWeek()->format('Y-m-d')); ?>" 
                                   required>
                        </div>
                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-file-earmark-text"></i> Generate Report
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Monthly Report -->
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="bi bi-calendar-month text-info" style="font-size: 4rem;"></i>
                    <h4 class="mt-3">Monthly Report</h4>
                    <p class="text-muted">View attendance for a month</p>
                    <form action="<?php echo e(route('reports.monthly')); ?>" method="GET" class="mt-4">
                        <div class="mb-3">
                            <label class="form-label">Select Month</label>
                            <input type="month" 
                                   name="month" 
                                   class="form-control" 
                                   value="<?php echo e(now()->format('Y-m')); ?>" 
                                   required>
                        </div>
                        <button type="submit" class="btn btn-info w-100 text-white">
                            <i class="bi bi-file-earmark-text"></i> Generate Report
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Links -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="bi bi-link-45deg"></i> Quick Links</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <a href="<?php echo e(route('attendance.history')); ?>" class="btn btn-outline-primary w-100 mb-2">
                        <i class="bi bi-clock-history"></i> View Attendance History
                    </a>
                </div>
                <div class="col-md-6">
                    <a href="<?php echo e(route('attendance.index')); ?>" class="btn btn-outline-success w-100 mb-2">
                        <i class="bi bi-calendar-check"></i> Mark Today's Attendance
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Testing_code\resources\views/reports/index.blade.php ENDPATH**/ ?>