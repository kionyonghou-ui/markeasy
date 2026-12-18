<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AuthadminController;
use App\Http\Controllers\Users\AuthController;
use App\Http\Controllers\Users\UserController;
use App\Http\Controllers\V1\BrandController;
use App\Http\Controllers\V1\CategoryController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth/admin')->group(function (){
    //Route::post('/register',[AuthadminController::class, 'register'])->name('register');
    Route::post('/login', [AuthadminController::class, 'login'])->name('login');
});

//route for admin 
Route::middleware(['authAdmin:admin'])->prefix('admin')->group(function (){
    //profile
    Route::get('/profile', [AdminController::class, 'profile'])->middleware('permission:access_users');
    Route::put('/update', [AdminController::class, 'update'])->name('update')->middleware('permission:update_users');
    Route::post('/logout', [AuthadminController::class, 'logout'])->name('logout');
    //brand
    Route::get('/brands', [BrandController::class, 'index'])->name('index')->middleware('permission:brand_access');
    Route::post('/brands', [BrandController::class, 'create'])->name('create')->middleware('permission:brand_create');
    Route::put('/brands/{id}', [BrandController::class, 'update'])->name('update')->middleware('permission:brand_update');
    Route::delete('/brands/{id}', [BrandController::class, 'delete'])->name('delete')->middleware('permission:brand_delete');
    //categories
    Route::get('/categories', [CategoryController::class, 'index'])->name('index')->middleware('permission:category_access');
    Route::post('/categories', [CategoryController::class, 'create'])->name('create')->middleware('permission:category_create');
    Route::put('/categories/{id}', [CategoryController::class, 'update'])->name('update')->middleware('permission:category_update');
    Route::delete('/categories/{id}', [CategoryController::class, 'delete'])->name('delete')->middleware('permission:category_delete');


});

Route::prefix('auth/customer')->group(function (){
    Route::post('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/login',[AuthController::class, 'login'])->name('login');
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