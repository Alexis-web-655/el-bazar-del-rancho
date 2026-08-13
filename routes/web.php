<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Home');
})->name('home');

Route::get('/productos', function () {
    return Inertia::render('Products/Index');
})->name('products.index');

Route::get('/productos/{slug}', function (string $slug) {
    return Inertia::render('Products/Show', [
        'slug' => $slug,
    ]);
})->name('products.show');

Route::get('/carrito', function () {
    return Inertia::render('Cart/Index');
})->name('cart.index');

Route::get('/acceder', function () {
    return Inertia::render('Auth/Login');
})->name('login');

Route::get('/registro', function () {
    return Inertia::render('Auth/Register');
})->name('register');

Route::get('/vendedor/productos/crear', function () {
    return Inertia::render('Seller/Products/Create');
})->name('seller.products.create');
