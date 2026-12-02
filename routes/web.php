<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AuthProfileController;
use App\Http\Controllers\AdminController;

// Public pages
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/catalog', [HomeController::class, 'catalog'])->name('catalog');
Route::get('/product/{slug?}', [HomeController::class, 'product'])->name('product');
Route::get('/news', [HomeController::class, 'news'])->name('news');
Route::match(['get', 'post'], '/city', [HomeController::class, 'city'])->name('city');
Route::get('/menu', [HomeController::class, 'menu'])->name('menu');

// Cart & Order
Route::get('/basket', [CartController::class, 'index'])->name('basket');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/promo', [CartController::class, 'applyPromo'])->name('cart.promo');
Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
Route::get('/order/success/{id}', [CartController::class, 'success'])->name('order.success');

// Auth & Profile
Route::get('/login', [AuthProfileController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthProfileController::class, 'login'])->name('login.post');
Route::get('/register', [AuthProfileController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthProfileController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthProfileController::class, 'logout'])->name('logout');

Route::get('/profil', [AuthProfileController::class, 'profile'])->name('profil');
Route::post('/profil/update', [AuthProfileController::class, 'updateProfile'])->name('profil.update');
Route::post('/profil/password', [AuthProfileController::class, 'changePassword'])->name('profil.password');
Route::post('/profil/bonus', [AuthProfileController::class, 'activateBonusCode'])->name('profil.bonus');

// Reviews & Wishlist
Route::post('/product/{id}/review', [AuthProfileController::class, 'storeReview'])->name('review.store');
Route::post('/wishlist/toggle/{id}', [AuthProfileController::class, 'toggleWishlist'])->name('wishlist.toggle');

// Admin Panel
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::post('/products', [AdminController::class, 'storeProduct'])->name('products.store');
    Route::post('/products/delete/{id}', [AdminController::class, 'deleteProduct'])->name('products.delete');
    Route::post('/news', [AdminController::class, 'storeNews'])->name('news.store');
    Route::post('/news/delete/{id}', [AdminController::class, 'deleteNews'])->name('news.delete');
    Route::post('/orders/{id}/status', [AdminController::class, 'updateOrderStatus'])->name('orders.status');
});

// Errors
Route::view('/403', 'errors.403')->name('403');
Route::view('/404', 'errors.404')->name('404');
