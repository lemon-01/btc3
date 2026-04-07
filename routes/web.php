<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\LessonController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('courses', CourseController::class);
Route::post('courses/{id}/restore', [CourseController::class, 'restore'])->name('courses.restore');

Route::get('lessons', [LessonController::class, 'overview'])->name('lessons.overview');
Route::resource('courses.lessons', LessonController::class)->except(['show'])->shallow();

Route::resource('enrollments', EnrollmentController::class)->only(['index', 'create', 'store', 'destroy']);
