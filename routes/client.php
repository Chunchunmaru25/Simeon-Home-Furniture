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
use App\Http\Controllers\OrderController;
use Symfony\Component\HttpKernel\Controller\ErrorController;
use Illuminate\Http\Request;
use App\Http\Middleware\EnsureGuestUserId;
use App\Http\Middleware\IsClient;
use App\Http\Controllers\CartController;
use App\Http\Middleware\CheckCart;
use App\Http\Middleware\ProfileVerified;

// SHOP ROUTES
Route::middleware([])->group(function () {
    Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');

    Route::prefix('shop')->name('shop.')->group(function () {
        Route::get('/details', [ShopController::class, 'shopdetails'])->name('details');
        Route::get('/detailsAR', [ShopController::class, 'shopdetailsAR'])->name('detailsAR');

            Route::middleware(['auth'])->group(function () {
                Route::get('/cart', [ShopController::class, 'shopcart'])->name('cart');
            });
        
            Route::middleware(['verified', 'auth', CheckCart::class, ProfileVerified::class])->group(function () {
                Route::get('/checkout', [ShopController::class, 'checkout'])->name('checkout');
                Route::post('/checkout/place-order', [OrderController::class, 'PlaceOrder'])->name('PlaceOrder');
            });
    });
})->name('shop.shop');

Route::middleware(['auth'])->group(function () {
     Route::prefix('cart')->name('cart.')->group(function () {
            Route::post('/add-to-cart', [CartController::class, 'addToCart'])->name('addToCart');
            Route::post('/add-to-cart-default', [CartController::class, 'addToCartNoAR'])->name('addToCartNoAR');
            Route::delete('/remove/{cart_number}', [CartController::class, 'removeCart'])->name('removeCart');
     });
})->name('cart.cart');

// MY ACCOUNT
Route::middleware([IsActive::class, IsClient::class, 'auth'])->group(function () {
    Route::get('/MyAccount', [Account::class, 'MyAccount'])->name('MyAccount.index');

    Route::prefix('MyAccount')->name('MyAccount.')->group(function () {

    });
})->name('my-account.my-account');