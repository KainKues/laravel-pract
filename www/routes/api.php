<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\CategoriesController;

Route::resource('users', UsersController::class);
Route::resource('products', ProductsConroller::class);
Route::resource('categories', categoriesContoller::class);
