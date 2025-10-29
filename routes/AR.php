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


    Route::get('/ar-view', function () {
        return view('model-viewer.table');
    });

?>