<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\Admin\SchoolClassController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Guru\AssignmentController as GuruAssignmentController;
use App\Http\Controllers\Guru\AttendanceController as GuruAttendanceController;
use App\Http\Controllers\Guru\DashboardController as GuruDashboardController;
use App\Http\Controllers\Guru\MaterialController as GuruMaterialController;
use App\Http\Controllers\Guru\SubmissionController as GuruSubmissionController;
use App\Http\Controllers\Siswa\StudentAssignmentController;
use App\Http\Controllers\Siswa\StudentDashboardController;
use App\Http\Controllers\Siswa\StudentMaterialController;
use App\Http\Controllers\Siswa\StudentReportController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route(Auth::user()->role.'.dashboard');
    }

    return redirect()->route('login');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'redirectToRole'])->name('dashboard');

    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::resource('users', UserController::class)->except('show');
        Route::resource('classes', SchoolClassController::class)->except('show');
        Route::resource('subjects', SubjectController::class)->except('show');
        Route::resource('schedules', ScheduleController::class)->except('show');
    });

    Route::prefix('guru')->name('guru.')->middleware('role:guru')->group(function () {
        Route::get('/dashboard', [GuruDashboardController::class, 'index'])->name('dashboard');
        Route::get('/schedules/{schedule}', [GuruDashboardController::class, 'show'])->name('schedules.show');
        Route::get('/schedules/{schedule}/materials/create', [GuruMaterialController::class, 'create'])->name('schedules.materials.create');
        Route::post('/schedules/{schedule}/materials', [GuruMaterialController::class, 'store'])->name('schedules.materials.store');
        Route::get('/materials/{material}/download', [GuruMaterialController::class, 'download'])->name('materials.download');
        Route::delete('/materials/{material}', [GuruMaterialController::class, 'destroy'])->name('materials.destroy');
        Route::get('/schedules/{schedule}/assignments/create', [GuruAssignmentController::class, 'create'])->name('schedules.assignments.create');
        Route::post('/schedules/{schedule}/assignments', [GuruAssignmentController::class, 'store'])->name('schedules.assignments.store');
        Route::get('/assignments/{assignment}/edit', [GuruAssignmentController::class, 'edit'])->name('assignments.edit');
        Route::put('/assignments/{assignment}', [GuruAssignmentController::class, 'update'])->name('assignments.update');
        Route::delete('/assignments/{assignment}', [GuruAssignmentController::class, 'destroy'])->name('assignments.destroy');
        Route::get('/schedules/{schedule}/attendance', [GuruAttendanceController::class, 'edit'])->name('schedules.attendance.edit');
        Route::put('/schedules/{schedule}/attendance', [GuruAttendanceController::class, 'update'])->name('schedules.attendance.update');
        Route::get('/assignments/{assignment}/submissions', [GuruSubmissionController::class, 'index'])->name('assignments.submissions.index');
        Route::get('/submissions/{submission}/download', [GuruSubmissionController::class, 'download'])->name('submissions.download');
        Route::patch('/submissions/{submission}/grade', [GuruSubmissionController::class, 'grade'])->name('submissions.grade');
    });

    Route::prefix('siswa')->name('siswa.')->middleware('role:siswa')->group(function () {
        Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
        Route::get('/schedules/{schedule}', [StudentDashboardController::class, 'show'])->name('schedules.show');
        Route::get('/assignments/{assignment}', [StudentAssignmentController::class, 'show'])->name('assignments.show');
        Route::post('/assignments/{assignment}/submission', [StudentAssignmentController::class, 'storeSubmission'])->name('assignments.submission.store');
        Route::get('/materials/{material}/download', [StudentMaterialController::class, 'download'])->name('materials.download');
        Route::get('/report', [StudentReportController::class, 'index'])->name('report');
    });
});
