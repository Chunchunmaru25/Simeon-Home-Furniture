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
use App\Http\Middleware\CreateAddress;
use App\Http\Middleware\ProfileVerified;
use App\Http\Middleware\ClientAuth;
use App\Http\Controllers\Users\Client\ClientCrudController;

// NEWSPAPER
Route::middleware([])->group(function () {
 Route::post('/newspaper', [ClientCrudController::class, 'subscribe'])->name('subscribe');
})->name('newspaper.subscribe');

// SHOP ROUTES
Route::middleware([])->group(function () {
    Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');

    Route::prefix('shop')->name('shop.')->group(function () {
        Route::get('/details', [ShopController::class, 'shopdetails'])->name('details');
        Route::get('/detailsAR', [ShopController::class, 'shopdetailsAR'])->name('detailsAR');

            Route::middleware([ClientAuth::class])->group(function () {
                Route::get('/cart', [ShopController::class, 'shopcart'])->name('cart');
                Route::get('/wishlistAdd/{product_id}', [ShopController::class, 'wishlistAdd'])->name('wishlistAdd');
            });
        
            Route::middleware([CreateAddress::class, CheckCart::class,'verified', ClientAuth::class])->group(function () {
                Route::get('/checkout', [ShopController::class, 'checkout'])->name('checkout');
                Route::post('/checkout/place-order', [OrderController::class, 'PlaceOrder'])->name('PlaceOrder');
            });
    });
})->name('shop.shop');

Route::middleware([ClientAuth::class])->group(function () {
     Route::prefix('cart')->name('cart.')->group(function () {
            Route::post('/add-to-cart', [CartController::class, 'addToCart'])->name('addToCart');
            Route::post('/add-to-cart-default', [CartController::class, 'addToCartNoAR'])->name('addToCartNoAR');
            Route::delete('/remove/{cart_number}', [CartController::class, 'removeCart'])->name('removeCart');
            Route::post('/update', [CartController::class, 'update'])->name('update'); 
     });
      Route::prefix('c_Order')->name('c_Order.')->group(function () {
        Route::get('/client/cancel/order/{id}/{order_number}', [CartController::class, 'cancelOrder'])->name('CancelOrder');
        Route::post('/client/update/{id}/{order_number}/{status}', [CartController::class, 'UpdateOrder'])->name('UpdateOrder');
      });
})->name('cart.cart');


// MY ACCOUNT
Route::middleware([ClientAuth::class, IsActive::class, IsClient::class])->group(function () {
    Route::get('/MyAccount', [Account::class, 'MyAccount'])->name('MyAccount.index');

    Route::prefix('MyAccount')->name('MyAccount.')->group(function () {
        Route::get('/overview', [Account::class, 'overview'])->name('overview');
        Route::get('/profile', [Account::class, 'profile'])->name('profile');
        Route::get('/my-profile/edit', [Account::class, 'edit'])->name('profile.edit');
        Route::get('/addresses', [Account::class, 'addresses'])->name('addresses');
       Route::patch('/addresses/{id}/default', [Account::class, 'setDefault'])->name('setDefault');


        Route::get('/addresses/Add_address', [Account::class, 'Add_address'])->name('addresses.Add_address');
        Route::get('/addresses/Edit_address', [Account::class, 'Edit_address'])->name('addresses.Edit_address');
        Route::get('/wishlist', [Account::class, 'wishlist'])->name('wishlist');
        Route::get('/orders', [Account::class, 'orders'])->name('orders');
        Route::get('/orders/Show_Order', [Account::class, 'Show_Order'])->name('orders.Show_Order');
        Route::get('/change-password', [Account::class, 'changePassword'])->name('password');
        Route::get('/delete-account', [Account::class, 'deleteAccount'])->name('delete');

        Route::get('/rate_product', [Account::class, 'rateProduct'])->name('rateProduct');


        Route::get('/order-details', [Account::class, 'OrderDetails'])->name('OrderDetails');
        Route::get('/view-model', [Account::class, 'ViewModel'])->name('ViewModel');

        Route::post('/submit/feedback', [Account::class, 'Feedback'])->name('Feedback');
    });
    Route::prefix('Update')->name('Update.')->group(function () {
        Route::post('/Add-Address', [Account::class, 'AddAddress'])->name('AddAddress');
        Route::post('/UpdateProfile', [Account::class, 'UpdateProfile'])->name('UpdateProfile');
        route::post('/receivedOrder/{id}/{order_number}', [OrderController::class, 'receivedOrder'])->name('receivedOrder');
    });

})->name('my-account.my-account');