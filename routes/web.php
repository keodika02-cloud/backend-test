<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('admin')->group(function () {
    Route::get('/', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('admin.dashboard');
    // Builder Routes
    Route::get('/builder/{id}', [App\Http\Controllers\Admin\BuilderController::class, 'index'])->name('builder.index');
    Route::put('/builder/{id}', [App\Http\Controllers\Admin\BuilderController::class, 'update'])->name('builder.update');

    Route::resource('screens', App\Http\Controllers\Admin\ScreenController::class);
    Route::post('/screens/{id}/duplicate', [App\Http\Controllers\Admin\ScreenController::class, 'duplicate'])->name('screens.duplicate');
    Route::post('/screens/{id}/publish', [App\Http\Controllers\Admin\ScreenController::class, 'publish'])->name('screens.publish');
    Route::resource('styles', App\Http\Controllers\Admin\StyleController::class);
    Route::resource('actions', App\Http\Controllers\Admin\ActionController::class);
    Route::resource('components', App\Http\Controllers\Admin\ComponentController::class);
    Route::resource('lists', App\Http\Controllers\Admin\ListController::class);

    // New "No-Code" Friendly Routes
    Route::resource('attendances', App\Http\Controllers\Admin\AttendanceController::class)->only(['index']);
    Route::get('/configuration', [App\Http\Controllers\Admin\ConfigurationController::class, 'index'])->name('admin.configuration');
    Route::post('/configuration', [App\Http\Controllers\Admin\ConfigurationController::class, 'update'])->name('admin.configuration.update');
});

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/'); // Or login route
})->name('logout');
