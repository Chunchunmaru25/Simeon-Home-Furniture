<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Users\Admin\AdminController;
use App\Http\Controllers\Users\Admin\DashboardController;
use App\Http\Controllers\Users\Admin\InsertController;
use App\Http\Controllers\Users\Admin\InsertImageController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\Category\Section;
use App\Http\Controllers\Jerome\J;
use App\Http\Controllers\ModelController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Middleware\IsActive;
use App\Http\Middleware\IsAdmin;
use App\Http\Middleware\AdminAuth;
use App\Http\Middleware\RestrictByIP;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\Users\Admin\Collection;


Route::middleware(['ip.restrict'])->group(function () {
    Route::get('/control-panel', [AdminController::class, 'login'])->name('admin.login');
    Route::post('/control-panel', [AdminController::class, 'auth'])->name('admin.auth');
    Route::post('/control-panel-verify', [AdminController::class, 'verifyCode'])->name('admin.verify');
    
    // ============================================== MUST ADMIN ===================================================== //
    Route::middleware([AdminAuth::class, IsAdmin::class , IsActive::class])->group(function () {
        
            // ============================================== SOLO SIDEBAR ===================================================== //
            Route::get('/main/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
            Route::get('/inventory', [InventoryController::class, 'inventory'])->name('admin.inventory');
            Route::get('/promotion', [DashboardController::class, 'promotion'])->name('admin.promotion');
            // ============================================== SOLO SIDEBAR ===================================================== //


            // ============================================== PREFIX SIDEBAR ===================================================== //
            Route::prefix('products')->name('products.')->group(function () {
                // all products
                Route::get('/allproducts', [DashboardController::class, 'allproducts'])->name('allproducts');
                // Category
                Route::get('/category', [DashboardController::class, 'category'])->name('category');
                // Collection
                Route::get('/collection', [DashboardController::class, 'collection'])->name('collection');
                // Archive
                Route::get('/archive', [DashboardController::class, 'archive'])->name('archive');
                // AR Model
                Route::get('/ArModel', [DashboardController::class, 'ArModel'])->name('ArModel');
                Route::get('/ArModel-s023813212xxxc123', [DashboardController::class, 'ArModelUpdate'])->name('ArModelUpdate');
                // reviews
                Route::get('/reviews', [DashboardController::class, 'reviews'])->name('reviews');
                // gallery
                Route::get('/productgallery', [DashboardController::class, 'productgallery'])->name('productgallery');

                // additional routes
                Route::get('/productdetails', [DashboardController::class, 'productdetails'])->name('productdetails');
                Route::get('/product-details-edit', [DashboardController::class, 'productdetailsedit'])->name('product-details-edit');
                Route::get('/ColorProductDetails', [DashboardController::class, 'ColorProductDetails'])->name('ColorProductDetails');
                Route::get('/productcolor', [DashboardController::class, 'productcolor'])->name('productcolor');
                Route::get('/productcolorAddImage', [DashboardController::class, 'productcolorAddImage'])->name('productcolorAddImage');
                // Route::get('/productgallery', [DashboardController::class, 'AddProductGallery'])->name('AddProductGallery');
            });

            Route::prefix('orders')->name('orders.')->group(function () {
                Route::get('/allorders', [DashboardController::class, 'allorders'])->name('allorders');
                Route::get('/ReturnAndRefunds', [DashboardController::class, 'ReturnAndRefunds'])->name('ReturnAndRefunds');
                Route::get('/OrderTracking', [DashboardController::class, 'OrderTracking'])->name('OrderTracking');
                Route::get('/History', [DashboardController::class, 'History'])->name('History');


                Route::get('/admin/orders/{id}', [OrderController::class, 'show']);
                Route::get('/admin/orders/details/{id}', [OrderController::class, 'show']);
                Route::get('/admin/orders/details/history/{id}', [OrderController::class, 'showHistory']);
                Route::get('/Model/View', [OrderController::class, 'OrderModel'])->name('OrderModel');


                // routes/web.php
                Route::get('customer-orders/{userId}', [OrderController::class, 'passId']);
            });

            Route::prefix('notifications')->name('notifications.')->group(function () {
                Route::post('/mark-as-read/{notificationId}', [OrderController::class, 'markAsRead'])->name('markAsRead');
            });

            Route::prefix('customers')->name('customers.')->group(function () {
                Route::get('/list', [J::class, 'customerList'])->name('list');
                Route::get('/export', [J::class, 'export'])->name('export');
            });

             Route::prefix('inventory')->name('inventory.')->group(function () {
                Route::post('/edit', [InventoryController::class, 'edit'])->name('edit');
                Route::post('/discount', [InventoryController::class, 'discount'])->name('discount');
            });
            // ============================================== PREFIX SIDEBAR ===================================================== //



            Route::middleware([AdminAuth::class, 'verified'])->group(function () {
                Route::prefix('s')->name('s.')->group(function () {
                    Route::get('/settings', [SettingsController::class, 'settings'])->name('settings');

                    Route::prefix('settings')->name('settings.')->group(function () {
                        Route::get('/settings-edit', [SettingsController::class, 'settingsEdit'])->name('settings.edit');
                        Route::post('/settings-update', [SettingsController::class, 'settingsUpdate'])->name('settings.update');
                    });
                });
            })->name('settings.settings');

            Route::middleware([AdminAuth::class, 'verified'])->group(function () {
                Route::prefix('p')->name('p.')->group(function () {
                    Route::get('/profile', [ProfileController::class, 'index'])->name('index');

                    Route::prefix('profile')->name('profile.')->group(function () {
                        Route::get('/edit', [ProfileController::class, 'ProfileEdit'])->name('edit');
                        Route::post('/update', [ProfileController::class, 'ProfileUpdate'])->name('update');
                    });
                });
            })->name('profile.profile');





            // ============================================== POST METHOD ===================================================== //
            Route::prefix('a')->name('a.')->group(function () {
                // ADD NEW CATEGORY
                Route::post('/UploadModel', [ModelController::class, 'UploadModel'])->name('UploadModel');


                Route::post('/SaveAddColor', [InsertController::class, 'SaveAddColor'])->name('saveaddcolor');
                Route::post('/SaveAddMaterial', [InsertController::class, 'SaveAddMaterial'])->name('saveaddmaterial');
                route::post('/SaveAddSlug', [InsertController::class, 'SaveAddSlug'])->name('saveaddslug');
                route::post('/SaveAddType', [InsertController::class, 'SaveAddType'])->name('saveaddtype');
                route::post('/SaveAddRoom', [InsertController::class, 'SaveAddRoom'])->name('saveaddroom');

                route::post('/DeleteColor', [InsertController::class, 'DeleteColor'])->name('DeleteColor');
                route::post('/addNewColor', [InsertController::class, 'addNewColor'])->name('addNewColor');
                
                                // Routes for Materials
                Route::post('/DeleteMaterial', [InsertController::class, 'DeleteMaterial'])->name('DeleteMaterial');
                Route::post('/addNewMaterial', [InsertController::class, 'addNewMaterial'])->name('addNewMaterial');

                Route::post('/DeleteType', [InsertController::class, 'DeleteType'])->name('DeleteType');
                Route::post('/addNewType', [InsertController::class, 'addNewType'])->name('addNewType');

                Route::post('/DeleteRoom', [InsertController::class, 'DeleteRoom'])->name('DeleteRoom');
                Route::post('/addNewRoom', [InsertController::class, 'addNewRoom'])->name('addNewRoom');

                Route::post('/DeleteSlug', [InsertController::class, 'DeleteSlug'])->name('DeleteSlug');
                Route::post('/addNewSlug', [InsertController::class, 'addNewSlug'])->name('addNewSlug');

                // ADD NEW PRODUCT
                route::post('/SaveNewProduct', [ProductController::class, 'SaveNewProduct'])->name('SaveNewProduct');
                // GALLERY PRODUCT
                route::post('/SaveProductImage', [InsertImageController::class, 'SaveProductImage'])->name('SaveProductImage');
                route::post('/SaveThumbnail', [InsertImageController::class, 'SaveThumbnail'])->name('SaveThumbnail');
                // ADD NEW IMAGE FOR COLOR PRODUCTS
                 Route::post('/SaveproductcolorAddImage/{Request_productId}/{ColorName}',[InsertImageController::class, 'SaveproductcolorAddImage'])->name('SaveproductcolorAddImage');
                // DISPLAY = TRUE
                route::post('/displayProduct/{product_id}', [ProductController::class, 'displayProduct'])->name('displayProduct');


                route::post('/declineOrder', [OrderController::class, 'declineOrder'])->name('declineOrder');
                route::post('/approveOrder/{id}/{order_number}', [OrderController::class, 'approveOrder'])->name('approveOrder');
                route::post('/shipOrder/{id}/{order_number}', [OrderController::class, 'shipOrder'])->name('shipOrder');
                route::post('/pickupOrder/{id}/{order_number}', [OrderController::class, 'pickupOrder'])->name('pickupOrder');


                route::post('/feedback/reply', [AdminController::class, 'feedbackReply'])->name('feedbackReply');
            });


            Route::prefix('collection')->name('collection.')->group(function () {
                route::post('/addHero', [Collection::class, 'hero'])->name('hero');
                route::delete('/deleteHero/{id}/', [Collection::class, 'deletehero'])->name('deletehero');
                route::post('/shop', [Collection::class, 'shop'])->name('shop');
                route::post('/showcase', [Collection::class, 'showcase'])->name('showcase');
                route::post('/weekly', [Collection::class, 'weekly'])->name('weekly');
                route::delete('/deleteWeekly/{id}/', [Collection::class, 'deleteweekly'])->name('deleteweekly');
            });
            // ============================================== POST METHOD ===================================================== //

            // ============================================== DELETE METHOD ===================================================== //
            Route::prefix('category')->name('category.')->group(function () {
                Route::delete('/category/{type}/{id}', [Section::class, 'destroy'])->name('category.destroy');
                Route::get('/category/edit', [Section::class, 'edit'])->name('edit');
            });
            // ============================================== DELETE METHOD ===================================================== //
    });
    // ============================================== MUST ADMIN ===================================================== //
});