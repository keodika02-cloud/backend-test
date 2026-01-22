<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BootController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ActionController;

use App\Http\Controllers\ScreenController;
use App\Http\Controllers\ListController;
use App\Http\Controllers\SyncController;
use App\Http\Controllers\UploadController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')->group(function () {
    // Public routes
    Route::middleware('throttle:60,1')->group(function () {
        Route::get('/boot', [BootController::class, 'index']);
        Route::post('/login', [LoginController::class, 'login'])->name('login');
        Route::get('/screen/{code}', [ScreenController::class, 'show']);
    });

    // Protected routes
    Route::middleware(['auth:sanctum', 'throttle:200,1'])->group(function () {
        Route::post('/act', [ActionController::class, 'handle']);
        Route::get('/list/{code}', [ListController::class, 'index']);
        Route::post('/sync', [SyncController::class, 'sync']);
        Route::post('/up', [UploadController::class, 'upload']);
        Route::get('/noti', [NotificationController::class, 'index']);
        Route::post('/report', [ReportController::class, 'report']);
        Route::post('/logout', [LoginController::class, 'logout']);
        Route::delete('/me', [UserController::class, 'delete']);
    });
});
