<?php

use App\Http\Controllers\LearningController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


// Group all web routes
Route::middleware('web')->group(function () {

    Route::get('/', function () {
        return view('login');
    })->name('login');

    Route::post('/login', [UserController::class, 'loginUser'])->name('loginUser');

    Route::get('/signup', function () {
        return view('signup');
    });

    Route::post('/signup', [UserController::class, 'storeUserData'])->name('signupUser');

    Route::get('/dashboard', [LearningController::class, 'dashboardPage'])
        ->middleware('auth')
        ->name('dashboard');

    Route::get('/dashboard_admin', [LearningController::class, 'dashboardAdmin'])
        ->middleware('auth')
        ->name('dashboard_admin');

    Route::put('/course/{id}/update-status', [LearningController::class, 'updateStatus'])
        ->name('course.updateStatus');

    Route::put('/course/{id}/update-comments', [LearningController::class, 'updateComment'])
        ->name('course.updateComment');

    Route::post('/logout', [UserController::class, 'logout'])->name('logout');
});
