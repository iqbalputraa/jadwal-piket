<?php

use App\Http\Controllers\Admin\CleaningScheduleController as AdminCleaningScheduleController;
use App\Http\Controllers\Admin\SchoolClassController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\CleaningScheduleController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Guest routes
Route::get('/', [CleaningScheduleController::class, 'index'])->name('home');
Route::get('/class/{class}', [CleaningScheduleController::class, 'showClass'])->name('class.schedule');

// Auth (simple)
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login']);
});

Route::post('logout', [AuthController::class, 'logout'])->name('logout');

// Admin routes (requires login)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Assign schedules per class (from class manage page)
    Route::post('classes/{class}/assign-schedules', [SchoolClassController::class, 'assignSchedules'])->name('classes.assignSchedules');

    // School Classes
    Route::resource('classes', SchoolClassController::class);

    // Students
    Route::resource('students', StudentController::class);

    // Users Management (Admin only)
    Route::resource('users', UserController::class)->middleware('admin');

    // Note: Individual schedule management removed, now managed via class page
});
