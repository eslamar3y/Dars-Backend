<?php

use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Instructor\CourseController as InstructorCourseController;
use App\Http\Controllers\Instructor\LessonController;
use App\Http\Controllers\Instructor\SessionController;
use App\Http\Controllers\Payment\StripeController;
use App\Http\Controllers\Student\CourseController as StudentCourseController;
use App\Http\Controllers\Student\EnrollmentController;
use App\Http\Controllers\Student\ProgressController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:api')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::post('/refresh', [AuthController::class, 'refresh']);
        Route::get('/me', [AuthController::class, 'me']);
    });
});

Route::post('/stripe/webhook', [StripeController::class, 'webhook']);

Route::get('/courses', [StudentCourseController::class, 'index']);
Route::get('/courses/{course}', [StudentCourseController::class, 'show']);

Route::middleware('auth:api')->group(function () {

    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::apiResource('users', AdminUserController::class);
        Route::get('courses', [AdminCourseController::class, 'index']);
        Route::get('courses/pending', [AdminCourseController::class, 'pending']);
        Route::post('courses/{course}/approve', [AdminCourseController::class, 'approve']);
    });

    Route::middleware('role:instructor')->prefix('instructor')->group(function () {
        Route::apiResource('courses', InstructorCourseController::class);
        Route::get('courses/{course}/students', [InstructorCourseController::class, 'students']);

        Route::prefix('courses/{course}')->group(function () {
            Route::apiResource('lessons', LessonController::class);
        });

        Route::prefix('lessons/{lesson}')->group(function () {
            Route::apiResource('sessions', SessionController::class);
        });
    });

    Route::middleware('role:student')->group(function () {
        Route::post('/courses/{course}/checkout', [StripeController::class, 'checkout']);
        Route::get('/my-courses', [EnrollmentController::class, 'index']);

        Route::middleware('enrollment')->prefix('courses/{course}')->group(function () {
            Route::get('/lessons', [StudentCourseController::class, 'lessons']);
            Route::get('/lessons/{lesson}/sessions', [StudentCourseController::class, 'sessions']);
            Route::get('/sessions/{session}/content', [StudentCourseController::class, 'sessionContent']);

            Route::post('/sessions/{session}/complete', [ProgressController::class, 'complete']);
            Route::get('/progress', [ProgressController::class, 'progress']);
        });
    });
});
