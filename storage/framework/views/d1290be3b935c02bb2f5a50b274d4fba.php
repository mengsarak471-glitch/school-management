

<?php $__env->startPush('styles'); ?>
<style>
    /* ── Quiz dark theme variables ── */
    :root {
        --quiz-bg:      #0F172A;
        --quiz-card:    #1E293B;
        --quiz-border:  #334155;
        --quiz-primary: #6366F1;
        --quiz-success: #10B981;
        --quiz-danger:  #EF4444;
        --quiz-warning: #F59E0B;
        --quiz-text:    #F8FAFC;
        --quiz-muted:   #94A3B8;
    }

    .quiz-section {
        background: var(--quiz-bg);
        min-height: 100vh;
        padding: 28px 0;
    }

    .quiz-card {
        background: var(--quiz-card);
        border: 1px solid var(--quiz-border);
        border-radius: 16px;
        transition: transform 0.2s, box-shadow 0.2s, border-color 0.2s;
        color: var(--quiz-text);
        overflow: hidden;
    }

    .quiz-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 32px rgba(99,102,241,0.2);
        border-color: var(--quiz-primary);
    }

    .quiz-card .card-badge {
        font-size: 0.72rem;
        padding: 4px 10px;
        border-radius: 20px;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    .quiz-card .stat-pill {
        background: rgba(99,102,241,0.12);
        border: 1px solid rgba(99,102,241,0.25);
        border-radius: 8px;
        padding: 6px 12px;
        font-size: 0.78rem;
        color: #A5B4FC;
        display: flex; align-items: center; gap: 6px;
    }

    .btn-quiz-take {
        background: var(--quiz-primary);
        color: white;
        border: none;
        border-radius: 10px;
        padding: 10px 20px;
        font-size: 0.875rem;
        font-weight: 600;
        transition: all 0.2s;
        text-decoration: none;
        display: inline-flex; align-items: center; gap: 8px;
    }

    .btn-quiz-take:hover {
        background: #4F46E5;
        color: white;
        box-shadow: 0 4px 14px rgba(99,102,241,0.4);
        transform: translateY(-1px);
    }

    .btn-quiz-manage {
        background: rgba(99,102,241,0.1);
        color: #A5B4FC;
        border: 1px solid rgba(99,102,241,0.3);
        border-radius: 8px;
        padding: 6px 14px;
        font-size: 0.78rem;
        font-weight: 600;
        transition: all 0.2s;
        text-decoration: none;
        display: inline-flex; align-items: center; gap: 6px;
    }

    .btn-quiz-manage:hover {
        background: var(--quiz-primary);
        color: white;
        border-color: var(--quiz-primary);
    }

    .quiz-header-bar {
        background: linear-gradient(135deg, #1E293B 0%, #0F172A 100%);
        border-bottom: 1px solid var(--quiz-border);
        padding: 20px 0;
    }

    .create-quiz-btn {
        background: var(--quiz-primary);
        color: white;
        border: none;
        border-radius: 12px;
        padding: 11px 22px;
        font-weight: 600;
        display: inline-flex; align-items: center; gap: 8px;
        transition: all 0.2s;
        text-decoration: none;
    }

    .create-quiz-btn:hover {
        background: #4F46E5;
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 4px 14px rgba(99,102,241,0.4);
    }

    .stats-bar {
        background: var(--quiz-card);
        border: 1px solid var(--quiz-border);
        border-radius: 12px;
        padding: 16px 20px;
        color: var(--quiz-text);
    }

    .stats-bar .stat-item {
        text-align: center;
        padding: 0 20px;
        border-right: 1px solid var(--quiz-border);
    }

    .stats-bar .stat-item:last-child { border-right: none; }

    .stats-bar .stat-num {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--quiz-primary);
    }

    .stats-bar .stat-lbl {
        font-size: 0.75rem;
        color: var(--quiz-muted);
    }

    /* Status badges */
    .status-active  { background: rgba(16,185,129,0.15); color: #34D399; border:1px solid rgba(16,185,129,0.3); }
    .status-draft   { background: rgba(148,163,184,0.15); color: #94A3B8; border:1px solid rgba(148,163,184,0.3); }
    .status-closed  { background: rgba(239,68,68,0.15);  color: #F87171; border:1px solid rgba(239,68,68,0.3); }

    .subject-tag {
        background: rgba(99,102,241,0.15);
        color: #A5B4FC;
        border-radius: 6px;
        padding: 3px 8px;
        font-size: 0.75rem;
        border: 1px solid rgba(99,102,241,0.25);
    }

    .empty-quiz-state {
        background: var(--quiz-card);
        border: 2px dashed var(--quiz-border);
        border-radius: 20px;
        padding: 60px 20px;
        text-align: center;
        color: var(--quiz-muted);
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="quiz-section">
    <div class="container-fluid" style="max-width:1200px;">

        
        <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
            <div>
                <h3 class="mb-1" style="color:var(--quiz-text); font-weight:700;">
                    <i class="bi bi-question-circle-fill me-2" style="color:var(--quiz-primary);"></i>Quiz Center
                </h3>
                <p class="mb-0" style="color:var(--quiz-muted); font-size:0.875rem;">
                    គ្រប់គ្រង និងប្រើប្រាស់ Quiz ទាំងអស់
                </p>
            </div>
            <a href="<?php echo e(route('quiz.create')); ?>" class="create-quiz-btn">
                <i class="bi bi-plus-lg"></i> បង្កើត Quiz ថ្មី
            </a>
        </div>

        
        <div class="stats-bar mb-4 d-flex flex-wrap">
            <div class="stat-item">
                <div class="stat-num"><?php echo e($quizzes->total()); ?></div>
                <div class="stat-lbl">Quiz សរុប</div>
            </div>
            <div class="stat-item">
                <div class="stat-num" style="color:#34D399;"><?php echo e($quizzes->where('status','active')->count()); ?></div>
                <div class="stat-lbl">សកម្ម</div>
            </div>
            <div class="stat-item">
                <div class="stat-num" style="color:#F59E0B;"><?php echo e($quizzes->where('status','draft')->count()); ?></div>
                <div class="stat-lbl">Draft</div>
            </div>
            <div class="stat-item">
                <div class="stat-num" style="color:#F87171;"><?php echo e($quizzes->where('status','closed')->count()); ?></div>
                <div class="stat-lbl">បិទ</div>
            </div>
        </div>

        
        <?php if($quizzes->count() > 0): ?>
        <div class="row g-4 mb-4">
            <?php $__currentLoopData = $quizzes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $quiz): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-12 col-md-6 col-xl-4">
                <div class="quiz-card h-100 d-flex flex-column">
                    
                    <div style="height:4px; background:linear-gradient(90deg,#6366F1,#8B5CF6);"></div>

                    <div class="p-4 flex-fill d-flex flex-column">
                        
                        <div class="d-flex align-items-center gap-2 mb-3 flex-wrap">
                            <span class="card-badge status-<?php echo e($quiz->status); ?>">
                                <?php echo e($quiz->status === 'active' ? '● Active' : ($quiz->status === 'draft' ? '○ Draft' : '✕ Closed')); ?>

                            </span>
                            <?php if($quiz->subject): ?>
                                <span class="subject-tag">
                                    <i class="bi bi-book me-1"></i><?php echo e($quiz->subject->name); ?>

                                </span>
                            <?php endif; ?>
                        </div>

                        
                        <h5 class="mb-2" style="color:var(--quiz-text); font-weight:700; line-height:1.3;">
                            <?php echo e($quiz->title); ?>

                        </h5>

                        <?php if($quiz->description): ?>
                        <p class="mb-3" style="color:var(--quiz-muted); font-size:0.82rem; line-height:1.5;">
                            <?php echo e(Str::limit($quiz->description, 80)); ?>

                        </p>
                        <?php endif; ?>

                        
                        <div class="d-flex flex-wrap gap-2 mb-4">
                            <div class="stat-pill">
                                <i class="bi bi-question-circle" style="color:#6366F1;"></i>
                                <?php echo e($quiz->questions_count); ?> Questions
                            </div>
                            <div class="stat-pill">
                                <i class="bi bi-clock" style="color:#F59E0B;"></i>
                                <?php echo e($quiz->duration_minutes); ?> min
                            </div>
                            <div class="stat-pill">
                                <i class="bi bi-trophy" style="color:#10B981;"></i>
                                Pass: <?php echo e($quiz->passing_score); ?>%
                            </div>
                        </div>

                        
                        <?php if($quiz->classroom): ?>
                        <div class="mb-3" style="font-size:0.8rem; color:var(--quiz-muted);">
                            <i class="bi bi-door-open me-1"></i>
                            <?php echo e($quiz->classroom->grade); ?> - <?php echo e($quiz->classroom->name); ?>

                        </div>
                        <?php endif; ?>

                        <div class="mt-auto d-flex gap-2 align-items-center flex-wrap">
                            <?php if($quiz->status === 'active' && $quiz->questions_count > 0): ?>
                                <a href="<?php echo e(route('quiz.take', $quiz)); ?>" class="btn-quiz-take flex-fill justify-content-center">
                                    <i class="bi bi-play-circle-fill"></i> Start Quiz
                                </a>
                            <?php endif; ?>
                            <a href="<?php echo e(route('quiz.questions.create', $quiz)); ?>" class="btn-quiz-manage">
                                <i class="bi bi-pencil-square"></i> Manage
                            </a>
                            <form action="<?php echo e(route('quiz.destroy', $quiz)); ?>" method="POST" class="d-inline">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn-quiz-manage"
                                        style="color:#F87171; border-color:rgba(239,68,68,0.3); background:rgba(239,68,68,0.08);"
                                        onclick="return confirm('Delete this quiz?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php echo e($quizzes->links()); ?>


        <?php else: ?>
        <div class="empty-quiz-state">
            <i class="bi bi-question-diamond" style="font-size:3.5rem; color:#334155; display:block; margin-bottom:16px;"></i>
            <h5 style="color:#64748B; margin-bottom:8px;">មិនទាន់មាន Quiz</h5>
            <p style="color:#475569; font-size:0.875rem; margin-bottom:20px;">
                បង្កើត Quiz ដំបូងរបស់អ្នក ហើយចូរចែករំលែកជូនសិស្ស
            </p>
            <a href="<?php echo e(route('quiz.create')); ?>" class="create-quiz-btn">
                <i class="bi bi-plus-lg"></i> បង្កើត Quiz
            </a>
        </div>
        <?php endif; ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Testing_code\resources\views/quiz/index.blade.php ENDPATH**/ ?>