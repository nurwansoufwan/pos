<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\ProductController;
use App\Models\Customer;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

route::get('/product' , [ProductController::class,"index"]);

route::get('/pelanggan' , [PelangganController::class,"index"]);

route::get('/categories' , [CategoryController::class,"index"]);

route::get('/customers' , [CustomerController::class,"index"]);
