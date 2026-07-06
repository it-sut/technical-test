<?php

use App\Http\Controllers\ExampleController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('category', CategoryController::class)->except(['show']);

Route::resource('product', ProductController::class)->except(['show']);

Route::resource('inventory', InventoryController::class)->except(['show']);

Route::resource('order', OrderController::class)->except(['show']);