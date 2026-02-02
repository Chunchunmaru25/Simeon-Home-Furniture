<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Users\Admin\AdminController;
use App\Http\Controllers\Users\Admin\DashboardController;
use App\Http\Controllers\Users\Admin\InsertController;
use App\Http\Controllers\Users\Admin\InsertImageController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\Category\Section;
use App\Http\Controllers\Jerome\J;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Middleware\IsActive;
use App\Http\Middleware\IsAdmin;
use App\Http\Middleware\RestrictByIP;

Route::middleware(['ip.restrict'])->group(function () {
    Route::get('/control-panel', [AdminController::class, 'login'])->name('admin.login');
    Route::post('/control-panel', [AdminController::class, 'auth'])->name('admin.auth');
    Route::post('/control-panel-verify', [AdminController::class, 'verifyCode'])->name('admin.verify');
    
    // ============================================== MUST ADMIN ===================================================== //
    Route::middleware(['auth', 'ip.restrict', IsAdmin::class , IsActive::class])->group(function () {
        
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
            });

            Route::prefix('customers')->name('customers.')->group(function () {
                Route::get('/list', [J::class, 'customerList'])->name('list');
                Route::get('/export', [J::class, 'export'])->name('export');
            });
            // ============================================== PREFIX SIDEBAR ===================================================== //


            // ============================================== POST METHOD ===================================================== //
            Route::prefix('a')->name('a.')->group(function () {
                // ADD NEW CATEGORY
                Route::post('/SaveAddColor', [InsertController::class, 'SaveAddColor'])->name('saveaddcolor');
                Route::post('/SaveAddMaterial', [InsertController::class, 'SaveAddMaterial'])->name('saveaddmaterial');
                route::post('/SaveAddSlug', [InsertController::class, 'SaveAddSlug'])->name('saveaddslug');
                route::post('/SaveAddType', [InsertController::class, 'SaveAddType'])->name('saveaddtype');
                route::post('/SaveAddRoom', [InsertController::class, 'SaveAddRoom'])->name('saveaddroom');

                // ADD NEW PRODUCT
                route::post('/SaveNewProduct', [ProductController::class, 'SaveNewProduct'])->name('SaveNewProduct');

                // GALLERY PRODUCT
                route::post('/SaveProductImage', [InsertImageController::class, 'SaveProductImage'])->name('SaveProductImage');
                route::post('/SaveThumbnail', [InsertImageController::class, 'SaveThumbnail'])->name('SaveThumbnail');

                // ADD NEW IMAGE FOR COLOR PRODUCTS
                 Route::post('/SaveproductcolorAddImage/{Request_productId}/{ColorName}',[InsertImageController::class, 'SaveproductcolorAddImage'])->name('SaveproductcolorAddImage');
            });

            Route::prefix('category')->name('category.')->group(function () {
                Route::delete('/category/{type}/{id}', [Section::class, 'destroy'])->name('category.destroy');

            });

            
            // ============================================== POST METHOD ===================================================== //
    });
    // ============================================== MUST ADMIN ===================================================== //




                    //removable routes
                Route::get('/add-color', [DashboardController::class, 'addColor'])->name('addcolor');
                Route::get('/hex-picker', [DashboardController::class, 'hexPicker'])->name('hexpicker');   
                Route::get('/dropzone', [DashboardController::class, 'dropZone'])->name('dropzone');   
                Route::get('/add-material', [DashboardController::class, 'addMaterial'])->name('addmaterial');
                Route::get('/add-slug', [DashboardController::class, 'addSlug'])->name('addSlug');
                Route::get('/add-type', [DashboardController::class, 'addType'])->name('addType');
                Route::get('/add-room', [DashboardController::class, 'addRoom'])->name('addRoom');
                Route::get('/modal-test', [DashboardController::class, 'Modal'])->name('Modal');
                Route::get('/product-list', [DashboardController::class, 'ProductList'])->name('ProductList');
                Route::get('/try-page', [DashboardController::class, 'TryPage'])->name('TryPage');
                Route::post('/openai/send', [DashboardController::class, 'sendPrompt'])->name('sendPrompt');
});