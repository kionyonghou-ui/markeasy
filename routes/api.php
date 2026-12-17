<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AuthadminController;
use App\Http\Controllers\Users\AuthController;
use App\Http\Controllers\Users\UserController;
use Illuminate\Support\Facades\Route;

// Route::prefix('auth/admin')->group(function (){
//     Route::post('/register',[AuthadminController::class, 'register'])->name('register');
//     Route::post('/login', [AuthadminController::class, 'login'])->name('login');
// });

//route for admin 
Route::middleware(['authAdmin:admin'])->prefix('admin')->group(function (){
    //profile
    Route::get('/profile', [AdminController::class, 'profile'])->middleware('permission:view_users');
    Route::put('/update', [AdminController::class, 'update'])->name('update');

});

Route::prefix('auth/customer')->group(function (){
    Route::post('login',[AuthController::class, 'login'])->name('login');
});
//user route
Route::middleware(['authUsers:user'])->prefix('customer')->group(function (){
    //users
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
    Route::put('/update',[UserController::class, 'update'])->name('update');
    Route::post('/logout', [UserController::class, 'logout'])->name('logout');

    //order

    //payment

    //address
});