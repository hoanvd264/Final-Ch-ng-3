<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\DashboardController;

// Trang chủ
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Course routes
Route::resource('courses', CourseController::class);
Route::patch('/courses/{id}/restore', [CourseController::class, 'restore'])->name('courses.restore');
Route::delete('/courses/{id}/force-delete', [CourseController::class, 'forceDelete'])->name('courses.force-delete');

// Lesson routes
Route::prefix('courses/{course}')->group(function () {
    Route::get('/lessons', [LessonController::class, 'index'])->name('courses.lessons.index');
    Route::get('/lessons/create', [LessonController::class, 'create'])->name('courses.lessons.create');
    Route::post('/lessons', [LessonController::class, 'store'])->name('courses.lessons.store');
    Route::get('/lessons/{lesson}/edit', [LessonController::class, 'edit'])->name('courses.lessons.edit');
    Route::put('/lessons/{lesson}', [LessonController::class, 'update'])->name('courses.lessons.update');
    Route::delete('/lessons/{lesson}', [LessonController::class, 'destroy'])->name('courses.lessons.destroy');
});

// Enrollment routes
Route::get('/enrollments', [EnrollmentController::class, 'index'])->name('enrollments.index');
Route::get('/enrollments/create', [EnrollmentController::class, 'create'])->name('enrollments.create');
Route::post('/enrollments', [EnrollmentController::class, 'store'])->name('enrollments.store');

Route::prefix('courses/{course}/enrollments')->group(function () {
    Route::get('/', [EnrollmentController::class, 'index'])->name('courses.enrollments.index');
    Route::get('/create', [EnrollmentController::class, 'create'])->name('courses.enrollments.create');
    Route::post('/', [EnrollmentController::class, 'store'])->name('courses.enrollments.store');
    Route::delete('/{enrollment}', [EnrollmentController::class, 'destroy'])->name('courses.enrollments.destroy');
});