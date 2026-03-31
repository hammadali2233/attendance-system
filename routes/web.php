<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\User\DashboardController;
use App\Http\Controllers\User\AttendanceController;
use App\Http\Controllers\User\LeaveController;
use App\Http\Controllers\User\TaskController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\LeaveApprovalController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\GradeController;
use App\Http\Controllers\Admin\TaskAdminController;
use App\Http\Controllers\Admin\RoleController;

// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Auth Routes
Route::get('/register', [RegisterController::class, 'show'])->name('register');
Route::post('/register', [RegisterController::class, 'store']);
Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'store']);
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

// User Routes
Route::middleware(['auth', 'role:student'])->prefix('user')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('user.dashboard');
    Route::post('/attendance/mark', [AttendanceController::class, 'markAttendance'])->name('attendance.mark');
    Route::get('/attendance', [AttendanceController::class, 'viewAttendance'])->name('attendance.view');
    Route::get('/leave', [LeaveController::class, 'index'])->name('leave.index');
    Route::post('/leave', [LeaveController::class, 'store'])->name('leave.store');
    Route::get('/tasks', [TaskController::class, 'index'])->name('task.index');
    Route::post('/tasks/{task}/submit', [TaskController::class, 'submit'])->name('task.submit');
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/students', [StudentController::class, 'index'])->name('admin.students.index');
    Route::get('/students/{student}', [StudentController::class, 'show'])->name('admin.students.show');
    Route::delete('/students/{student}', [StudentController::class, 'destroy'])->name('admin.students.destroy');
    Route::get('/leaves', [LeaveApprovalController::class, 'index'])->name('admin.leaves.index');
    Route::put('/leaves/{leave}', [LeaveApprovalController::class, 'update'])->name('admin.leaves.update');
    Route::get('/reports', [ReportController::class, 'index'])->name('admin.reports.index');
    Route::post('/reports/generate', [ReportController::class, 'generate'])->name('admin.reports.generate');
    Route::get('/grades', [GradeController::class, 'index'])->name('admin.grades.index');
    Route::post('/grades', [GradeController::class, 'store'])->name('admin.grades.store');
    Route::delete('/grades/{grade}', [GradeController::class, 'destroy'])->name('admin.grades.destroy');
    Route::get('/tasks', [TaskAdminController::class, 'index'])->name('admin.tasks.index');
    Route::get('/tasks/create', [TaskAdminController::class, 'create'])->name('admin.tasks.create');
    Route::post('/tasks', [TaskAdminController::class, 'store'])->name('admin.tasks.store');
    Route::get('/tasks/{task}', [TaskAdminController::class, 'show'])->name('admin.tasks.show');
    Route::put('/tasks/{task}/review', [TaskAdminController::class, 'review'])->name('admin.tasks.review');
    Route::get('/roles', [RoleController::class, 'index'])->name('admin.roles.index');
    Route::post('/roles', [RoleController::class, 'store'])->name('admin.roles.store');
    Route::post('/roles/assign', [RoleController::class, 'assignRole'])->name('admin.roles.assign');
    Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->name('admin.roles.destroy');
});