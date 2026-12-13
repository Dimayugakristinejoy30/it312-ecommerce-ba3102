<?php

use App\Modules\Users\Http\Controllers\AuthController;
use App\Modules\Users\Http\Controllers\AddressController;
use Illuminate\Support\Facades\Route;

// Users team - Users & Auth

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Address Book routes
Route::middleware('auth')->group(function () {
    Route::resource('/account/addresses', AddressController::class)
        ->except(['show']);

    Route::patch(
        '/account/addresses/{address}/default',
        [AddressController::class, 'setDefault']
    )->name('addresses.default');
});
