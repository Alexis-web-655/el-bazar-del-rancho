<?php

use App\Http\Controllers\AddressController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\GoogleDriveController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductCatalogController;
use App\Http\Controllers\ProductImageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Seller\OrderStatusController;
use App\Http\Controllers\Seller\ProductController as SellerProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/productos', [ProductCatalogController::class, 'index'])->name('products.index');
Route::get('/productos/{product}', [ProductCatalogController::class, 'show'])->name('products.show');
Route::get('/imagenes-productos/{productImage}', ProductImageController::class)->name('product-images.show');

Route::get('/acceder', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/acceder', [AuthenticatedSessionController::class, 'store'])->name('login.store');
Route::post('/salir', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
Route::get('/registro', [RegisteredUserController::class, 'create'])->name('register');
Route::post('/registro', [RegisteredUserController::class, 'store'])->name('register.store');

Route::prefix('carrito')->name('cart.')->group(function (): void {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/productos/{product}', [CartController::class, 'store'])->name('items.store');
    Route::patch('/articulos/{cartItem}', [CartController::class, 'update'])->name('items.update');
    Route::delete('/articulos/{cartItem}', [CartController::class, 'destroy'])->name('items.destroy');
});

Route::post('/direcciones', [AddressController::class, 'store'])->name('addresses.store');
Route::put('/direcciones/{address}', [AddressController::class, 'update'])->name('addresses.update');
Route::delete('/direcciones/{address}', [AddressController::class, 'destroy'])->name('addresses.destroy');
Route::get('/perfil', [ProfileController::class, 'show'])->name('profile.show');
Route::get('/notificaciones/{notification}', [NotificationController::class, 'show'])->name('notifications.show');
Route::get('/pedidos', [OrderController::class, 'index'])->name('orders.index');
Route::post('/pedidos', [OrderController::class, 'store'])->name('orders.store');
Route::get('/pedidos/{order}', [OrderController::class, 'show'])->name('orders.show');

Route::prefix('vendedor')->name('seller.')->group(function (): void {
    Route::get('/productos', [SellerProductController::class, 'index'])->name('products.index');
    Route::get('/productos/crear', [SellerProductController::class, 'create'])->name('products.create');
    Route::post('/productos', [SellerProductController::class, 'store'])->name('products.store');
    Route::get('/productos/{product}/editar', [SellerProductController::class, 'edit'])->name('products.edit');
    Route::put('/productos/{product}', [SellerProductController::class, 'update'])->name('products.update');
    Route::delete('/productos/{product}', [SellerProductController::class, 'destroy'])->name('products.destroy');
    Route::patch('/productos/{product}/restaurar', [SellerProductController::class, 'restore'])->name('products.restore');
    Route::patch('/pedidos/{order}/estado', [OrderStatusController::class, 'update'])->name('orders.status.update');
});

Route::prefix('administracion')->name('admin.')->group(function (): void {
    Route::get('/google-drive', [GoogleDriveController::class, 'index'])->name('google-drive.index');
    Route::get('/google-drive/conectar', [GoogleDriveController::class, 'connect'])->name('google-drive.connect');
    Route::get('/categorias', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/categorias', [CategoryController::class, 'store'])->name('categories.store');
    Route::put('/categorias/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categorias/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
    Route::patch('/categorias/{category}/restaurar', [CategoryController::class, 'restore'])->name('categories.restore');
    Route::get('/usuarios', [UserController::class, 'index'])->name('users.index');
    Route::patch('/usuarios/{user}', [UserController::class, 'update'])->name('users.update');
});

Route::get('/google-drive/callback', [GoogleDriveController::class, 'callback'])->name('google-drive.callback');
