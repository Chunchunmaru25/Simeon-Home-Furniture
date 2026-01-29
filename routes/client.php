<?php

use App\Http\Controllers\ModelController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Users\Admin\AdminController;
use App\Http\Controllers\Users\Client\ClientController;
use App\Http\Middleware\IsActive;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\UserEventController;
use App\Http\Controllers\Users\Admin\DashboardController;
use App\Http\Controllers\Users\Admin\InsertController;
use App\Http\Controllers\Users\Admin\InsertImageController;
use App\Http\Controllers\MyAccount\Account;
use App\Http\Controllers\InventoryController;
use App\Http\Middleware\IsAdmin;
use App\Http\Middleware\RestrictByIP;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Shop\ShopController;
use App\Http\Controllers\Error\Error;
use Symfony\Component\HttpKernel\Controller\ErrorController;
use Illuminate\Http\Request;
use App\Http\Middleware\EnsureGuestUserId;
use App\Http\Middleware\IsClient;

// SHOP ROUTES
Route::middleware([])->group(function () {
    Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');

    Route::prefix('shop')->name('shop.')->group(function () {
        Route::get('/details', [ShopController::class, 'shopdetails'])->name('details');
        Route::get('/cart', [ShopController::class, 'shopcart'])->name('cart');
        Route::get('/checkout', [ShopController::class, 'checkout'])->name('checkout');
    });
})->name('shop.shop');

// MODEL ROUTES
// Route::middleware([])->group(function () {
//     Route::prefix('model')->name('model.')->group(function () {
//         Route::get('/view', [ModelController::class, 'view'])->name('view');
//     });
// })->name('model.model');

// MY ACCOUNT
Route::middleware([IsActive::class, IsClient::class, 'auth'])->group(function () {
    Route::get('/MyAccount', [Account::class, 'MyAccount'])->name('MyAccount.index');

    Route::prefix('MyAccount')->name('MyAccount.')->group(function () {

    });
})->name('my-account.my-account');