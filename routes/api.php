<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Models\Category;
use App\Models\Difficulty;
use App\Http\Controllers\CourseSessionController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DifficultyController;

Route::get('/ping', function () {
    return response()->json([
        'message' => 'pong'
    ]);
});

Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{category}', [CategoryController::class, 'show']);

Route::get('/difficulties', [DifficultyController::class, 'index']);
Route::get('/difficulties/{difficulty}', [DifficultyController::class, 'show']);

// Öffentliche Kurse
Route::get('/courses', [CourseController::class, 'index']);
Route::get('/courses/{course}', [CourseController::class, 'show']);
Route::get('/courses/{course}/sessions', [CourseSessionController::class, 'index']);

// Auth
Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:api')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });
});

// Geschützte Trainer-Funktionen
Route::middleware('auth:api')->group(function () {
    Route::get('/trainer/courses', [CourseController::class, 'myCourses']);
    Route::post('/courses', [CourseController::class, 'store']);
    Route::put('/courses/{course}', [CourseController::class, 'update']);
    Route::delete('/courses/{course}', [CourseController::class, 'destroy']);
    Route::middleware('auth:api')->group(function () {
        Route::get('/trainer/courses', [CourseController::class, 'myCourses']);

        Route::post('/courses', [CourseController::class, 'store']);
        Route::put('/courses/{course}', [CourseController::class, 'update']);
        Route::delete('/courses/{course}', [CourseController::class, 'destroy']);

        Route::post('/courses/{course}/sessions', [CourseSessionController::class, 'store']);
        Route::put('/sessions/{courseSession}', [CourseSessionController::class, 'update']);
        Route::delete('/sessions/{courseSession}', [CourseSessionController::class, 'destroy']);
        Route::get('/sessions/{courseSession}/participants', [CourseSessionController::class, 'participants']);

        Route::post('/sessions/{courseSession}/bookings', [BookingController::class, 'store']);
        Route::get('/participant/bookings', [BookingController::class, 'myBookings']);
        Route::post('/bookings/{booking}/cancel', [BookingController::class, 'cancel']);
    });
});
Route::post('/categories', [CategoryController::class, 'store']);
Route::put('/categories/{category}', [CategoryController::class, 'update']);
Route::delete('/categories/{category}', [CategoryController::class, 'destroy']);

Route::post('/difficulties', [DifficultyController::class, 'store']);
Route::put('/difficulties/{difficulty}', [DifficultyController::class, 'update']);
Route::delete('/difficulties/{difficulty}', [DifficultyController::class, 'destroy']);
