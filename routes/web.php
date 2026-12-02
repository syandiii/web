<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;

Route::get('/register', [AuthController::class, 'showRegisterForm'])
    ->name('register.form');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register');

Route::get('/login', [AuthController::class, 'showLoginForm'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.post');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');


/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/admin', [AdminController::class, 'index'])
        ->name('admin.dashboard');

});


/*
|--------------------------------------------------------------------------
| User
|--------------------------------------------------------------------------
*/

 Route::middleware(['auth'])->group(function () {    Route::get('/user', [UserController::class, 'index'])
        ->name('user.dashboard');
       

Route::middleware(['auth'])->group(function () {

    // Peminjaman Alat
    Route::get('/user', [UserController::class, 'index'])
        ->name('user.dashboard');

    // Riwayat Peminjaman
    Route::get('/user/riwayat', [UserController::class, 'riwayat'])
        ->name('user.riwayat');

    // Daftar Alat
    Route::get('/user/alat', [UserController::class, 'alat'])
        ->name('user.alat');

        Route::get('/user/transaksi', [UserController::class, 'transaksi'])
    ->name('user.transaksi');

    // Profil
    Route::get('/user/profil', [UserController::class, 'profil'])
        ->name('user.profil');

});
});