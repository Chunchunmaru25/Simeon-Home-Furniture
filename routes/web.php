<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Users\Admin\AdminController;
use App\Http\Controllers\Users\Client\ClientController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Shop\ShopController;
use App\Http\Controllers\Error\Error;
use Symfony\Component\HttpKernel\Controller\ErrorController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [AuthController::class, 'welcome'])->name('welcome.index');


Route::get('/dashboard', function () {
    $user = Auth::user();

    if ($user->role === 'Client') {
        return redirect()->route('welcome.index');
    }
    else{
        return redirect()->route('diffuser.logout');
    }
})->middleware(['auth'])->name('dashboard.dashboard');


// JUMP HANDLER ROUTE
Route::get('/jump-handler', function () {
    return view('components.returnback-js');
})->name('jump.handler');


// SHOP ROUTES
Route::middleware([])->group(function () {
    Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');

     Route::prefix('shop')->name('shop.')->group(function () {
        Route::get('/details', [ShopController::class, 'shopdetails'])->name('details');
        Route::get('/cart', [ShopController::class, 'shopcart'])->name('cart');
        Route::get('/checkout', [ShopController::class, 'checkout'])->name('checkout');
    });
})->name('shop.shop');


// ERROR ROUTES
Route::middleware([])->group(function () {
        Route::get('/404', [Error::class, 'Error_404'])->name('error.404');
        Route::get('/403', [Error::class, 'Error_403'])->name('error.403');
        Route::get('/503', [Error::class, 'Error_503'])->name('error.503');
})->name('error');


// LOGOUT ROUTES
Route::middleware([])->group(function () {
        route::get('/logout', [AuthController::class, 'logout'])->name('web.logout');
        route::get('/d-logout', [AuthController::class, 'DiffUser'])->name('diffuser.logout');
})->name('logout');

// PROFILE ROUTES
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
// route:: get('/darkmode', function () {
//     return view('components/darkmode');
// })->name('darkmode.darkmode');

Route::fallback(function () {
    return redirect()->route('error.404');
});

require __DIR__.'/auth.php';
