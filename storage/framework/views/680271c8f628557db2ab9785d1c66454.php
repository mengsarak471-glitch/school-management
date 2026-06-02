<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e(config('app.name', 'Laravel')); ?> - ប្រព័ន្ធគ្រប់គ្រងវត្តមានសិស្ស</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <!-- Google Fonts: Noto Sans Khmer for proper Khmer rendering + Moul for headers -->
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Khmer:wght@400;500;600;700&family=Moul&display=swap" rel="stylesheet">

    <style>
        /* ===== CSS VARIABLES ===== */
        :root {
            --bg-color: #f8f9fa;
            --text-color: #212529;
            --card-bg: #ffffff;
            --sidebar-bg: linear-gradient(180deg, #2c3e50 0%, #34495e 100%);
            --navbar-bg: #ffffff;
            --border-color: #dee2e6;
            --table-head-bg: #f8f9fa;
            --input-bg: #ffffff;
            --muted-color: #6c757d;
        }

        [data-theme="dark"] {
            --bg-color: #111827;
            --text-color: #e9ecef;
            --card-bg: #1f2937;
            --sidebar-bg: linear-gradient(180deg, #0f172a 0%, #1e293b 100%);
            --navbar-bg: #1f2937;
            --border-color: #374151;
            --table-head-bg: #374151;
            --input-bg: #374151;
            --muted-color: #9ca3af;
        }

        /* ===== GLOBAL STYLES ===== */
        body {
            font-family: 'Noto Sans Khmer', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            transition: background-color 0.3s, color 0.3s;
            font-size: 0.9375rem;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            min-height: 100vh;
            background: var(--sidebar-bg);
            box-shadow: 2px 0 8px rgba(0,0,0,0.15);
        }

        .sidebar-brand {
            padding: 22px 16px 18px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            margin-bottom: 8px;
        }

        .sidebar-brand h5 {
            font-family: 'Moul', 'Noto Sans Khmer', serif;
            font-size: 1.2rem;
            font-weight: 400;
            color: #fff;
            margin: 0;
            letter-spacing: 0.5px;
            line-height: 1.5;
        }

        .sidebar-section {
            padding: 8px 16px 4px;
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: rgba(255,255,255,0.35);
        }

        .sidebar .nav-link {
            color: rgba(255,255,255,0.75);
            padding: 10px 16px;
            margin: 2px 8px;
            border-radius: 8px;
            transition: all 0.2s;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar .nav-link i {
            font-size: 1rem;
            width: 18px;
            text-align: center;
            flex-shrink: 0;
        }

        .sidebar .nav-link:hover {
            background-color: rgba(255,255,255,0.1);
            color: #fff;
            transform: translateX(3px);
        }

        .sidebar .nav-link.active {
            background-color: #3b82f6;
            color: #fff;
            box-shadow: 0 2px 8px rgba(59,130,246,0.4);
        }

        /* ===== NAVBAR ===== */
        .top-navbar {
            background: var(--navbar-bg) !important;
            box-shadow: 0 1px 4px rgba(0,0,0,0.08);
            transition: background-color 0.3s;
            padding: 10px 0;
        }

        .top-navbar .navbar-brand {
            font-family: 'Moul', 'Noto Sans Khmer', serif;
            font-size: 1.35rem;
            font-weight: 400;
            color: var(--text-color) !important;
            letter-spacing: 0.5px;
            line-height: 1.5;
        }

        /* ===== CARDS ===== */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 1px 6px rgba(0,0,0,0.07);
            margin-bottom: 20px;
            background-color: var(--card-bg);
            transition: background-color 0.3s;
            color: var(--text-color);
        }

        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 12px 12px 0 0 !important;
            padding: 14px 20px;
            border-bottom: none;
        }

        /* ===== STAT CARDS ===== */
        .stat-card {
            border-left: 4px solid;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 16px rgba(0,0,0,0.12) !important;
        }

        .stat-card.primary { border-left-color: #3b82f6; }
        .stat-card.success { border-left-color: #10b981; }
        .stat-card.danger  { border-left-color: #ef4444; }
        .stat-card.warning { border-left-color: #f59e0b; }
        .stat-card.info    { border-left-color: #06b6d4; }

        .stat-icon {
            font-size: 2rem;
            opacity: 0.8;
            line-height: 1;
        }

        /* ===== BUTTONS ===== */
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
        }

        .btn-back {
            width: 36px;
            height: 36px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            flex-shrink: 0;
        }

        .btn-back i { font-size: 1rem; }

        /* ===== TABLES ===== */
        .table {
            color: var(--text-color);
            background-color: var(--card-bg);
        }

        .table thead th {
            background-color: var(--table-head-bg);
            color: var(--muted-color);
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-color: var(--border-color);
            padding: 12px 16px;
        }

        .table tbody td {
            padding: 12px 16px;
            vertical-align: middle;
            border-color: var(--border-color);
            color: var(--text-color);
        }

        /* ===== PAGINATION - FIX OVERSIZED SVG ARROWS ===== */
        .pagination svg,
        nav[role="navigation"] svg {
            width: 14px !important;
            height: 14px !important;
            display: inline-block;
            vertical-align: middle;
        }

        .pagination .page-link {
            color: #667eea;
            border-color: var(--border-color);
            background-color: var(--card-bg);
            padding: 6px 12px;
            font-size: 0.875rem;
        }

        .pagination .page-item.active .page-link {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-color: #667eea;
            color: white;
        }

        /* ===== FORMS ===== */
        .form-control, .form-select {
            background-color: var(--input-bg);
            color: var(--text-color);
            border-color: var(--border-color);
        }

        .form-control:focus, .form-select:focus {
            background-color: var(--input-bg);
            color: var(--text-color);
        }

        /* ===== BADGES ===== */
        .badge {
            padding: 5px 10px;
            font-weight: 500;
            font-size: 0.8rem;
        }

        /* ===== PHOTOS ===== */
        .student-photo {
            width: 40px;
            height: 40px;
            object-fit: cover;
            border-radius: 50%;
            font-size: 0.875rem;
        }

        .profile-photo {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 12px;
        }

        .empty-icon {
            font-size: 3rem;
            display: block;
        }

        .page-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--text-color);
        }

        .alert { border-radius: 10px; border: none; }

        .progress {
            height: 8px;
            border-radius: 4px;
            background-color: var(--border-color);
        }

        /* ===== DARK MODE ===== */
        [data-theme="dark"] .table { --bs-table-bg: transparent; }
        [data-theme="dark"] .form-control,
        [data-theme="dark"] .form-select {
            background-color: var(--input-bg) !important;
            color: var(--text-color) !important;
            border-color: var(--border-color) !important;
        }
        [data-theme="dark"] .btn-outline-secondary {
            color: #9ca3af;
            border-color: #4b5563;
        }
        [data-theme="dark"] .text-muted { color: var(--muted-color) !important; }
        [data-theme="dark"] .dropdown-menu {
            background-color: var(--card-bg) !important;
            border-color: var(--border-color) !important;
        }
        [data-theme="dark"] .dropdown-item {
            color: var(--text-color) !important;
        }
        [data-theme="dark"] .dropdown-item:hover {
            background-color: var(--table-head-bg) !important;
        }
        [data-theme="dark"] .pagination .page-link {
            background-color: var(--card-bg) !important;
            border-color: var(--border-color) !important;
            color: #e9ecef !important;
        }
        [data-theme="dark"] .pagination .page-item.active .page-link {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
            color: white !important;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                top: 0;
                left: -260px;
                width: 260px;
                height: 100vh;
                z-index: 1050;
                transition: left 0.3s ease;
            }
            .sidebar.show { left: 0; }
            .sidebar-overlay {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,0.5);
                z-index: 1040;
            }
            .sidebar-overlay.show { display: block; }
            .main-content { margin-left: 0 !important; }
            .mobile-menu-btn { display: inline-flex !important; }
            .page-title { font-size: 1rem; }
            .stat-card { margin-bottom: 12px; }
            .table-responsive { font-size: 0.8125rem; }
        }

        @media (min-width: 769px) {
            .mobile-menu-btn { display: none !important; }
        }
    </style>

    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <div class="sidebar-overlay" id="sidebar-overlay"></div>

    <div class="container-fluid">
        <div class="row">
            <!-- ===== SIDEBAR ===== -->
            <nav class="col-md-2 d-md-block sidebar p-0" id="sidebar">
                <div class="position-sticky pt-0">
                    <div class="sidebar-brand d-flex align-items-center gap-2">
                        <i class="bi bi-mortarboard-fill text-white" style="font-size:1.6rem; flex-shrink:0;"></i>
                        <h5>វត្តមានសិស្ស</h5>
                    </div>

                    <div class="sidebar-section">កន្លែង</div>
                    <ul class="nav flex-column px-1">
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('dashboard')); ?>">
                                <i class="bi bi-speedometer2"></i><span>ផ្ទាំងគ្រប់គ្រង</span>
                            </a>
                        </li>
                    </ul>

                    <div class="sidebar-section mt-2">គ្រប់គ្រង</div>
                    <ul class="nav flex-column px-1">
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(request()->routeIs('classrooms.*') ? 'active' : ''); ?>" href="<?php echo e(route('classrooms.index')); ?>">
                                <i class="bi bi-door-open-fill"></i><span>បន្ទប់រៀន</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(request()->routeIs('students.*') ? 'active' : ''); ?>" href="<?php echo e(route('students.index')); ?>">
                                <i class="bi bi-people-fill"></i><span>សិស្ស</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(request()->routeIs('attendance.*') ? 'active' : ''); ?>" href="<?php echo e(route('attendance.index')); ?>">
                                <i class="bi bi-calendar-check"></i><span>វត្តមាន</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(request()->routeIs('attendance.monthly') ? 'active' : ''); ?>" href="<?php echo e(route('attendance.monthly')); ?>">
                                <i class="bi bi-calendar3"></i><span>វត្តមានប្រចាំខែ</span>
                            </a>
                        </li>
                    </ul>

                    <div class="sidebar-section mt-2">របាយការណ៍</div>
                    <ul class="nav flex-column px-1">
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(request()->routeIs('reports.*') ? 'active' : ''); ?>" href="<?php echo e(route('reports.index')); ?>">
                                <i class="bi bi-file-earmark-bar-graph"></i><span>របាយការណ៍</span>
                            </a>
                        </li>
                    </ul>

                    <div class="sidebar-section mt-2">ការសិក្សា</div>
                    <ul class="nav flex-column px-1">
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(request()->routeIs('subjects.*') ? 'active' : ''); ?>" href="<?php echo e(route('subjects.index')); ?>">
                                <i class="bi bi-book-fill"></i><span>មុខវិជ្ជា</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(request()->routeIs('exams.*') ? 'active' : ''); ?>" href="<?php echo e(route('exams.index')); ?>">
                                <i class="bi bi-pencil-square"></i><span>ការប្រឡង</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(request()->routeIs('assignments.*') ? 'active' : ''); ?>" href="<?php echo e(route('assignments.index')); ?>">
                                <i class="bi bi-journal-text"></i><span>ផ្ទះការ</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(request()->routeIs('grades.*') ? 'active' : ''); ?>" href="<?php echo e(route('grades.index')); ?>">
                                <i class="bi bi-award-fill"></i><span>ពិន្ទុ</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(request()->routeIs('grades.analytics') ? 'active' : ''); ?>" href="<?php echo e(route('grades.analytics')); ?>">
                                <i class="bi bi-graph-up"></i><span>ការវិភាគ</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(request()->routeIs('quiz.*') ? 'active' : ''); ?>" href="<?php echo e(route('quiz.index')); ?>">
                                <i class="bi bi-question-circle-fill"></i><span>Quiz</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(request()->routeIs('resources.*') ? 'active' : ''); ?>" href="<?php echo e(route('resources.index')); ?>">
                                <i class="bi bi-folder2-open"></i><span>ធនធានរៀន</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- ===== MAIN CONTENT ===== -->
            <main class="col-md-10 ms-sm-auto px-md-4 main-content">
                <nav class="navbar top-navbar navbar-expand-lg navbar-light mb-4 mt-2">
                    <div class="container-fluid px-0">
                        <button class="btn btn-outline-secondary mobile-menu-btn me-3" id="mobile-menu-toggle"
                                style="width:36px;height:36px;padding:0;display:none;align-items:center;justify-content:center;">
                            <i class="bi bi-list" style="font-size:1rem;"></i>
                        </button>
                        <span class="navbar-brand mb-0">ប្រព័ន្ធគ្រប់គ្រងវត្តមានសិស្ស</span>
                        <div class="d-flex align-items-center ms-auto gap-2">
                            <!-- Theme toggle -->
                            <button class="btn btn-outline-secondary" id="theme-toggle" title="ប្តូរធីម"
                                    style="width:36px;height:36px;padding:0;display:inline-flex;align-items:center;justify-content:center;">
                                <i class="bi bi-sun-fill" id="theme-icon" style="font-size:0.9rem;"></i>
                            </button>

                            <!-- User dropdown -->
                            <div class="dropdown">
                                <button class="btn btn-outline-secondary dropdown-toggle d-flex align-items-center gap-2"
                                        type="button" data-bs-toggle="dropdown"
                                        style="font-size:0.875rem; padding:4px 12px 4px 4px; border-radius:50px;">
                                    
                                    <div style="
                                        width: 34px; height: 34px;
                                        border-radius: 50%;
                                        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                                        display: flex; align-items: center; justify-content: center;
                                        color: white; font-weight: 700; font-size: 0.9rem;
                                        flex-shrink: 0; overflow: hidden;
                                    ">
                                        <?php echo e(mb_strtoupper(mb_substr(Auth::user()->name, 0, 1))); ?>

                                    </div>
                                    <span class="d-none d-md-inline"><?php echo e(Auth::user()->name); ?></span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow" style="min-width:220px; border-radius:14px; border:none; padding:8px;">
                                    
                                    <li class="px-3 py-2 mb-1">
                                        <div class="d-flex align-items-center gap-3">
                                            <div style="
                                                width: 44px; height: 44px;
                                                border-radius: 50%;
                                                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                                                display: flex; align-items: center; justify-content: center;
                                                color: white; font-weight: 700; font-size: 1.1rem;
                                                flex-shrink: 0;
                                            ">
                                                <?php echo e(mb_strtoupper(mb_substr(Auth::user()->name, 0, 1))); ?>

                                            </div>
                                            <div>
                                                <div style="font-size:0.875rem; font-weight:600; color:var(--text-color);">
                                                    <?php echo e(Auth::user()->name); ?>

                                                </div>
                                                <div style="font-size:0.75rem; color:var(--muted-color);">
                                                    <?php echo e(Auth::user()->email); ?>

                                                </div>
                                                <span class="badge bg-primary bg-opacity-10 text-primary mt-1" style="font-size:0.68rem;">
                                                    <?php echo e(Auth::user()->role_label); ?>

                                                </span>
                                            </div>
                                        </div>
                                    </li>
                                    <li><hr class="dropdown-divider my-1"></li>
                                    <li>
                                        <form method="POST" action="<?php echo e(route('logout')); ?>">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-2 py-2 rounded-3">
                                                <i class="bi bi-box-arrow-right"></i> ចាកចេញ
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </nav>

                <?php if(session('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i><?php echo e(session('success')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if(session('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo e(session('error')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if($errors->any()): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong><i class="bi bi-x-circle-fill me-2"></i>មានបញ្ហា:</strong>
                        <ul class="mb-0 mt-2">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php echo $__env->yieldContent('content'); ?>
            </main>
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // DataTables initialization
        $(document).ready(function() {
            $('.data-table').DataTable({ 
                pageLength: 10, 
                ordering: true, 
                searching: true,
                language: {
                    search: "ស្វែងរក:",
                    lengthMenu: "បង្ហាញ _MENU_ ជួរ",
                    info: "បង្ហាញ _START_ ដល់ _END_ នៃ _TOTAL_ ជួរ",
                    infoEmpty: "បង្ហាញ 0 ដល់ 0 នៃ 0 ជួរ",
                    infoFiltered: "(បានច្រោះពី _MAX_ ជួរសរុប)",
                    paginate: {
                        first: "ដំបូង",
                        last: "ចុងក្រោយ",
                        next: "បន្ទាប់",
                        previous: "មុន"
                    }
                }
            });
        });

        // Delete confirmation
        function confirmDelete(formId) {
            Swal.fire({
                title: 'តើអ្នកប្រាកដទេ?',
                text: 'អ្នកនឹងមិនអាចត្រលប់វាមកវិញបានទេ!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'បាទ/ចាស លុបចេញ!',
                cancelButtonText: 'បោះបង់'
            }).then((result) => {
                if (result.isConfirmed) document.getElementById(formId).submit();
            });
        }

        // Theme toggle
        const themeToggle = document.getElementById('theme-toggle');
        const themeIcon   = document.getElementById('theme-icon');
        const body        = document.body;
        const savedTheme  = localStorage.getItem('theme') || 'light';
        body.setAttribute('data-theme', savedTheme);
        updateThemeIcon(savedTheme);

        themeToggle.addEventListener('click', () => {
            const newTheme = body.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            body.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateThemeIcon(newTheme);
        });

        function updateThemeIcon(theme) {
            themeIcon.className = theme === 'dark' ? 'bi bi-moon-fill' : 'bi bi-sun-fill';
            themeIcon.style.fontSize = '0.9rem';
        }

        // Mobile menu toggle
        const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
        const sidebar          = document.getElementById('sidebar');
        const overlay          = document.getElementById('sidebar-overlay');

        if (mobileMenuToggle) {
            mobileMenuToggle.addEventListener('click', () => {
                sidebar.classList.toggle('show');
                overlay.classList.toggle('show');
            });
            overlay.addEventListener('click', () => {
                sidebar.classList.remove('show');
                overlay.classList.remove('show');
            });
        }
    </script>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Testing_code\resources\views/layouts/app.blade.php ENDPATH**/ ?>