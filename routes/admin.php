<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Users\Admin\AdminController;
use App\Http\Controllers\Users\Admin\DashboardController;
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
            Route::get('/allproducts', [DashboardController::class, 'allproducts'])->name('allproducts');
            Route::post('/allproducts', [DashboardController::class, 'Getallproducts'])->name('allproducts');
            Route::get('/addproducts', [DashboardController::class, 'addproducts'])->name('addproducts');
            Route::get('/productreviews', [DashboardController::class, 'productreviews'])->name('productreviews');
            Route::get('/productgallery', [DashboardController::class, 'productgallery'])->name('productgallery');

            Route::post('/save-color', [DashboardController::class, 'storeColor'])->name('savecolor');

        });
    });
});