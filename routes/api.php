<?php

use App\Http\Controllers\Api\V1\Auth\AuthController;
use App\Http\Controllers\Api\V1\Program\ProgramController;
use App\Http\Controllers\Api\V1\Resources\ResourceController;
use App\Http\Controllers\Api\V1\User\UserController;
use App\Http\Middleware\CheckTokenInactivity;
use Illuminate\Support\Facades\Route;


// =====================================================
// AUTH
// =====================================================

Route::prefix('auth')->controller(AuthController::class)->group(function () {

    Route::post('/login', 'login');

    Route::post('/logout', 'logout')->middleware('auth:sanctum');
    
});

Route::middleware(['auth:sanctum', CheckTokenInactivity::class])->group(function () {

    Route::get('dashboard/details' , [DashboardController::class, 'index']);
// =====================================================
// USERS
// =====================================================

Route::prefix('user')->controller(UserController::class)->group(function () {

    Route::post('/register', 'store');

    Route::get('/details', 'index');

    Route::put('/update/{id}', 'update');

    Route::delete('/delete/{id}', 'delete');

    Route::post('/restore/{id}', 'restore');
});


// =====================================================
// PROGRAMS
// =====================================================

Route::prefix('program')->controller(ProgramController::class)->group(function () {

    Route::post('/create', 'store');

    Route::get('/details', 'index');

    Route::put('/update/{id}', 'update');

    Route::delete('/delete/{id}', 'destroy');

});


// =====================================================
// Resources
// =====================================================

Route::prefix('resource')->controller(ResourceController::class)->group(function () {

    Route::post('/create', 'store');

    Route::get('/details', 'index');

    Route::put('/update/{id}', 'update');

    Route::delete('/delete/{id}', 'destroy');

});

});