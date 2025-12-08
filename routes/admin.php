<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Users\Admin\AdminController;
use App\Http\Controllers\Users\Admin\DashboardController;
use App\Http\Controllers\Users\Admin\InsertController;
use App\Http\Controllers\Users\Admin\InsertImageController;
use App\Http\Controllers\InventoryController;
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

        Route::get('/inventory', [InventoryController::class, 'inventory'])->name('admin.inventory');
        

        Route::prefix('a')->name('a.')->group(function () {
            // NAVIGATION ROUTES / SIDEBAR
            Route::get('/allproducts', [DashboardController::class, 'allproducts'])->name('allproducts');
            Route::get('/productreviews', [DashboardController::class, 'productreviews'])->name('productreviews');
            Route::get('/productgallery', [DashboardController::class, 'productgallery'])->name('productgallery');
            

            //post actions
            Route::post('/SaveAddColor', [InsertController::class, 'SaveAddColor'])->name('saveaddcolor');
            Route::post('/SaveAddMaterial', [InsertController::class, 'SaveAddMaterial'])->name('saveaddmaterial');
            route::post('/SaveAddSlug', [InsertController::class, 'SaveAddSlug'])->name('saveaddslug');
            route::post('/SaveAddType', [InsertController::class, 'SaveAddType'])->name('saveaddtype');
            route::post('/SaveAddRoom', [InsertController::class, 'SaveAddRoom'])->name('saveaddroom');

            Route::post('/SaveNewColor', [InsertController::class, 'ProductAddColors'])->name('product.addColors');
            Route::post('/SaveNewMaterial', [InsertController::class, 'ProductAddMaterials'])->name('product.addMaterials');
            route::post('/SaveNewSlug', [InsertController::class, 'ProductAddSlugs'])->name('product.addSlugs');
            route::post('/SaveNewType', [InsertController::class, 'ProductAddTypes'])->name('product.addTypes');
            route::post('/SaveNewRoom', [InsertController::class, 'ProductAddRooms'])->name('product.addRooms');

            Route::post('/allproducts', [InsertController::class, 'AddNewColumn'])->name('AddNewColumn');

            route::post('/SaveNewProduct', [InsertController::class, 'SaveNewProduct'])->name('SaveNewProduct');

            // GALLERY PRODUCT
            route::post('/SaveProductImage', [InsertImageController::class, 'SaveProductImage'])->name('SaveProductImage'); //DROPZONE IMAGE
            route::post('/SaveThumbnail', [InsertImageController::class, 'SaveThumbnail'])->name('SaveThumbnail'); //SAVE THUMBNAIL


            //removable routes
            Route::get('/add-color', [DashboardController::class, 'addColor'])->name('addcolor');
            Route::get('/hex-picker', [DashboardController::class, 'hexPicker'])->name('hexpicker');   
            Route::get('/dropzone', [DashboardController::class, 'dropZone'])->name('dropzone');   
            Route::get('/add-material', [DashboardController::class, 'addMaterial'])->name('addmaterial');
            Route::get('/add-slug', [DashboardController::class, 'addSlug'])->name('addSlug');
            Route::get('/add-type', [DashboardController::class, 'addType'])->name('addType');
            Route::get('/add-room', [DashboardController::class, 'addRoom'])->name('addRoom');
            
            
            //removable - for modals


            //insert routes

        });
    });
});