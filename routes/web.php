<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\ResourcesController;
use App\Http\Controllers\QuizController;
use Illuminate\Support\Facades\Route;

// ===== ROOT =====
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// ===== AUTH ROUTES (guest only) =====
Route::middleware('guest')->group(function () {
    Route::get('/login',  [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

// Logout (auth required)
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ===== PROTECTED ROUTES (auth required) =====
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Classrooms
    Route::resource('classrooms', ClassroomController::class);

    // Students
    Route::resource('students', StudentController::class);

    // Attendance
    Route::get('/attendance',          [AttendanceController::class, 'index'])  ->name('attendance.index');
    Route::post('/attendance',         [AttendanceController::class, 'store'])  ->name('attendance.store');
    Route::get('/attendance/history',  [AttendanceController::class, 'history'])->name('attendance.history');
    Route::get('/attendance/monthly',  [AttendanceController::class, 'monthly'])->name('attendance.monthly');

    // Reports
    Route::get('/reports',             [ReportController::class, 'index'])           ->name('reports.index');
    Route::get('/reports/daily',       [ReportController::class, 'daily'])           ->name('reports.daily');
    Route::get('/reports/weekly',      [ReportController::class, 'weekly'])          ->name('reports.weekly');
    Route::get('/reports/monthly',     [ReportController::class, 'monthly'])         ->name('reports.monthly');
    Route::get('/reports/daily/pdf',   [ReportController::class, 'exportDailyPdf'])  ->name('reports.daily.pdf');
    Route::get('/reports/monthly/pdf', [ReportController::class, 'exportMonthlyPdf'])->name('reports.monthly.pdf');

    // ── ACADEMIC MODULE ──
    Route::resource('subjects', SubjectController::class);
    Route::resource('exams', ExamController::class);
    Route::post('/exams/{exam}/results',                    [ExamController::class,       'saveResults'])      ->name('exams.results.save');
    Route::resource('assignments', AssignmentController::class);
    Route::post('/assignments/{assignment}/submissions',    [AssignmentController::class, 'saveSubmissions'])  ->name('assignments.submissions.save');
    Route::get('/grades',           [GradeController::class, 'index'])    ->name('grades.index');
    Route::get('/grades/enter',     [GradeController::class, 'enter'])    ->name('grades.enter');
    Route::post('/grades/save',     [GradeController::class, 'save'])     ->name('grades.save');
    Route::get('/grades/analytics', [GradeController::class, 'analytics'])->name('grades.analytics');

    // ── QUIZ MODULE ──
    Route::get('/quiz',                         [QuizController::class, 'index'])           ->name('quiz.index');
    Route::get('/quiz/create',                  [QuizController::class, 'create'])          ->name('quiz.create');
    Route::post('/quiz',                        [QuizController::class, 'store'])           ->name('quiz.store');
    Route::delete('/quiz/{quiz}',               [QuizController::class, 'destroy'])         ->name('quiz.destroy');
    Route::get('/quiz/{quiz}/questions',        [QuizController::class, 'questionsCreate']) ->name('quiz.questions.create');
    Route::post('/quiz/{quiz}/questions',       [QuizController::class, 'questionsStore'])  ->name('quiz.questions.store');
    Route::get('/quiz/{quiz}/take',             [QuizController::class, 'take'])            ->name('quiz.take');
    Route::post('/quiz/{quiz}/submit',          [QuizController::class, 'submit'])          ->name('quiz.submit');
    Route::get('/quiz/{quiz}/result/{attempt}', [QuizController::class, 'result'])          ->name('quiz.result');

    // ── LEARNING RESOURCES MODULE ──
    Route::prefix('resources')->name('resources.')->group(function () {
        Route::get('/',                                 [ResourcesController::class, 'index'])           ->name('index');
        Route::get('/search',                           [ResourcesController::class, 'search'])          ->name('search');
        // Folders
        Route::post('/folders',                         [ResourcesController::class, 'storeFolder'])     ->name('folders.store');
        Route::put('/folders/{folder}',                 [ResourcesController::class, 'updateFolder'])    ->name('folders.update');
        Route::delete('/folders/{folder}',              [ResourcesController::class, 'destroyFolder'])   ->name('folders.destroy');
        // Documents
        Route::post('/documents',                       [ResourcesController::class, 'storeDocument'])   ->name('documents.store');
        Route::put('/documents/{document}/rename',      [ResourcesController::class, 'renameDocument'])  ->name('documents.rename');
        Route::put('/documents/{document}/move',        [ResourcesController::class, 'moveDocument'])    ->name('documents.move');
        Route::delete('/documents/{document}',          [ResourcesController::class, 'destroyDocument']) ->name('documents.destroy');
        Route::get('/documents/{document}/download',    [ResourcesController::class, 'download'])        ->name('download');
        Route::get('/documents/{document}/preview',     [ResourcesController::class, 'preview'])         ->name('preview');
    });
});
