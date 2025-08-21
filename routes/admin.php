<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Users\Admin\AdminController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Middleware\IsActive;

Route::middleware(['auth', IsActive::class])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/sidebar1', [AdminController::class, 'sidebar1'])->name('admin.sidebar1');
        Route::get('/sidebar2', [AdminController::class, 'sidebar2'])->name('admin.sidebar2');
        Route::get('/sidebar3', [AdminController::class, 'sidebar3'])->name('admin.sidebar3');
    });
});
