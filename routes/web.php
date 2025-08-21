<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Users\Admin\AdminController;
use App\Http\Controllers\Users\Client\ClientController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Shop\ShopController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/welcome', [AuthController::class, 'welcome'])->name('welcome.index');

Route::get('/dashboard', function () {
    $user = Auth::user();

    if ($user->role === 'Admin') {
        return redirect()->route('admin.dashboard');
    }

    if ($user->role === 'Client') {
        return redirect()->route('client.dashboard');
    }

    abort(403);
})->middleware(['auth'])->name('dashboard.dashboard');

Route::get('/jump-handler', function () {
    return view('components.returnback-js');
})->name('jump.handler');

route:: get('/darkmode', function () {
    return view('components/darkmode');
})->name('darkmode.darkmode');

// Route::get('/returnback-js', function () {
//     return view('components/returnback-js');
// })->name('returnback-js');

Route::middleware([])->group(function () {
    Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');

     Route::prefix('shop')->name('shop.')->group(function () {
        Route::get('/details', [ShopController::class, 'shopdetails'])->name('details');
        Route::get('/cart', [ShopController::class, 'shopcart'])->name('cart');
        Route::get('/checkout', [ShopController::class, 'checkout'])->name('checkout');
    });
})->name('shop.shop');


Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');

     Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/edit', [ProfileController::class, 'ProfileEdit'])->name('profile.edit');
        Route::post('/update', [ProfileController::class, 'ProfileUpdate'])->name('profile.update');
    });
})->name('profile.profile');


// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });


route::get('/logout', [AuthController::class, 'logout'])->name('web.logout');

require __DIR__.'/auth.php';
