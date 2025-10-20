<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Users\Admin\AdminController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Middleware\IsActive;
use App\Http\Middleware\IsAdmin;
use App\Http\Middleware\RestrictByIP;

Route::middleware(['ip.restrict'])->group(function () {
    Route::get('/control-panel', [AdminController::class, 'login'])->name('admin.login');

    Route::post('/control-panel', [AdminController::class, 'auth'])->name('admin.auth');

    Route::post('/control-panel-verify', [AdminController::class, 'verifyCode'])->name('admin.verify');
    

    Route::middleware(['auth', 'ip.restrict', IsAdmin::class , IsActive::class])->group(function () {
        Route::get('/a', [AdminController::class, 'dashboard'])->name('admin.dashboard');

        Route::prefix('a')->name('a.')->group(function () {
            Route::get('/sidebar1', [AdminController::class, 'sidebar1'])->name('admin.sidebar1');
            Route::get('/sidebar2', [AdminController::class, 'sidebar2'])->name('admin.sidebar2');
            Route::get('/sidebar3', [AdminController::class, 'sidebar3'])->name('admin.sidebar3');
        });
    });
});