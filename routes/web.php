<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/leave-requests/{id}', [LeaveRequestController::class, 'show'])
        ->whereNumber('id')
        ->name('leave-requests.show');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('employees', EmployeeController::class);
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::get('/attendance/{attendanceRecord}', [AttendanceController::class, 'show'])
        ->whereNumber('attendanceRecord')
        ->name('attendance.show');

    Route::get('/leave-requests', [LeaveRequestController::class, 'index'])->name('leave-requests.index');
    Route::put('/leave-requests/{id}/approve', [LeaveRequestController::class, 'approve'])
        ->whereNumber('id')
        ->name('leave-requests.approve');
    Route::put('/leave-requests/{id}/reject', [LeaveRequestController::class, 'reject'])
        ->whereNumber('id')
        ->name('leave-requests.reject');
});

Route::middleware(['auth', 'role:employee'])->group(function () {
    Route::get('/attendance/history', [AttendanceController::class, 'history'])->name('attendance.history');
    Route::post('/attendance/check-in', [AttendanceController::class, 'checkIn'])->name('attendance.check-in');
    Route::post('/attendance/check-out', [AttendanceController::class, 'checkOut'])->name('attendance.check-out');

    Route::get('/leave-requests/my', [LeaveRequestController::class, 'my'])->name('leave-requests.my');
    Route::get('/leave-requests/create', [LeaveRequestController::class, 'create'])->name('leave-requests.create');
    Route::post('/leave-requests', [LeaveRequestController::class, 'store'])->name('leave-requests.store');
    Route::delete('/leave-requests/{id}', [LeaveRequestController::class, 'destroy'])
        ->whereNumber('id')
        ->name('leave-requests.destroy');
});

require __DIR__.'/auth.php';

