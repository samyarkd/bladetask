<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/products', function () {
    $response = file_get_contents('https://fakestoreapi.com/products');
    $data = json_decode($response, true);
    return view('products', ['data' => $data]);
})->name('products');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');
