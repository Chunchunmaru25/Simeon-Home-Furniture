<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Users\Admin\AdminController;
use App\Http\Controllers\Users\Client\ClientController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserEventController;
use App\Http\Controllers\Shop\ShopController;
use App\Http\Controllers\Error\Error;
use Symfony\Component\HttpKernel\Controller\ErrorController;
use Illuminate\Http\Request;
use App\Http\Middleware\EnsureGuestUserId;
use Illuminate\Support\Facades\Artisan;
// =============================================== LOCAL STORAGE USER EVENTS MIGRATION ROUTE ===================================================== //
Route::middleware('auth')->post('/user-events', [UserEventController::class, 'store']); // behavior to logged in users
Route::post('/ifUserlogged', [UserEventController::class, 'loggedInUsers'])->middleware('auth'); //imigrate user events if user is logged in
Route::post('/save-guest-event', [UserEventController::class, 'storeGuest']);; // behavior to guest users
Route::post('/set-guest-id', [UserEventController::class, 'setGuestId']);
// =============================================== LOCAL STORAGE USER EVENTS MIGRATION ROUTE ===================================================== //

Route::get('clear-cache', function(){
    Artisan::call('config:clear');
    Artisan::call('cache:clear');
    Artisan::call('route:clear');
    Artisan::call('view:clear');
    dd('all cache clear......');
});

Route::get('/testing', function () {
    return view('testingpage');
})->name('testing.page');

Route::get('/try', function () {
    return view('trypage');
})->name('try.page');

Route::get('/', [AuthController::class, 'welcome'])->name('welcome.index');


Route::get('/dashboard', function () {
    $user = Auth::user();

    if ($user->role === 'Client') {
        return redirect()->route('welcome.index')->with('just_logged_in', true);
    }
    else{
        return redirect()->route('diffuser.logout');
    }
})->middleware(['auth'])->name('dashboard.dashboard');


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


// Route::fallback(function () {
//     return redirect()->route('error.404');
// });

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');

     Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/edit', [ProfileController::class, 'ProfileEdit'])->name('profile.edit');
        Route::post('/update', [ProfileController::class, 'ProfileUpdate'])->name('profile.update');
    });
})->name('profile.profile');

// JUMP HANDLER ROUTE
Route::get('/jump-handler', function () {
    return view('components.returnback-js');
})->name('jump.handler');

require __DIR__.'/auth.php';
