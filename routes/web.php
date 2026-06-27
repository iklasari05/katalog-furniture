<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FurnitureController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminFurnitureController;

/*
|--------------------------------------------------------------------------
| Halaman User
|--------------------------------------------------------------------------
*/

Route::get('/', [FurnitureController::class, 'index'])->name('home');

Route::get('/detail/{id}', [FurnitureController::class, 'detail'])
    ->name('furniture.detail');

Route::view('/jenis-furniture', 'jenis')->name('jenis');
Route::view('/profil', 'profil')->name('profil');
Route::view('/kontak', 'kontak')->name('kontak');


/*
|--------------------------------------------------------------------------
| Login Admin
|--------------------------------------------------------------------------
*/

Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.authenticate');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| Area Admin (Harus Login)
|--------------------------------------------------------------------------
*/

Route::middleware('admin')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // CRUD Furniture
    Route::resource('admin/furniture', AdminFurnitureController::class);

});