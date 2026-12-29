<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FeeController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('students', StudentController::class);
Route::resource('teachers', TeacherController::class)->except(['show']);

Route::get('attendance', [AttendanceController::class, 'index'])->name('attendance.index');
Route::post('attendance', [AttendanceController::class, 'store'])->name('attendance.store');

Route::get('fees', [FeeController::class, 'index'])->name('fees.index');
Route::post('fees/{student}/pay', [FeeController::class, 'pay'])->name('fees.pay');
Route::get('fees/defaulters', [FeeController::class, 'defaulters'])->name('fees.defaulters');
