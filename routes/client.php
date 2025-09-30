<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Users\Admin\AdminController;
use App\Http\Controllers\Users\Client\ClientController;
use App\Http\Middleware\IsActive;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;


// Route::middleware(['auth'])->group(function () {
//     Route::get('/client/profile', [ClientController::class, 'profile'])->name('client.profile.index');

//      Route::prefix('profile')->name('profile.')->group(function () {
//         Route::get('/profile-edit', [ProfileController::class, 'ProfileEdit'])->name('profile.edit');
//         Route::post('/profile/image-update', [ProfileController::class, 'updateProfileImage'])->name('profile.image.update');
//     });
    
//     // Route::post('/profile/image/upload', [ProfileController::class, 'uploadImage'])->name('profile.image.upload');

// })->name('profile.profile');

