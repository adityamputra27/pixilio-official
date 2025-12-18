<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('index');
});

Route::get('/login', function () {
    return view('buyer.auth.login');
});

Route::get('/register', function () {
    return view('buyer.auth.register');
});

Route::get('/products/{uuid}/detail', function () {
    return view('buyer.products.detail');
});

Route::get('/products', function () {
    return view('buyer.products.paginated');
});

Route::get('/checkout/{uuid}', function () {
    return view('buyer.checkout.payment');
});
