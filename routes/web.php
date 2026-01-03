<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\AuthController;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/', [CatalogController::class, 'index']);
Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');

Route::post('/cart/add/{id}', [CatalogController::class, 'addToCart'])
    ->name('cart.add');

Route::post('/cart/buy/{id}', [CatalogController::class, 'buyNow'])
    ->name('cart.buy');

Route::patch('/cart/update/{id}', [CatalogController::class, 'updateCart'])
    ->name('cart.update');

Route::get('/api/products', [CatalogController::class, 'getProductsApi'])->name('api.products');
Route::post('/api/cart/add/{id}', [CatalogController::class, 'addToCartApi'])->name('api.cart.add');
Route::get('/api/cart', [CatalogController::class, 'getCartApi'])->name('api.cart');
Route::post('/api/checkout', [CatalogController::class, 'processCheckoutApi'])->name('api.checkout');

Route::post('/cart/remove/{id}', [CatalogController::class, 'removeFromCart'])
    ->name('cart.remove');

Route::get('/api/reviews', [CatalogController::class, 'getReviewsApi'])->name('api.reviews');
Route::post('/api/reviews', [CatalogController::class, 'submitReviewApi'])->name('api.reviews.submit');

Route::get('/checkout', [CatalogController::class, 'checkout']);
Route::post('/checkout', [CatalogController::class, 'processCheckout']);

Route::get('/info', function() {
    return redirect('/catalog');
});
Route::get('/payment', [CatalogController::class, 'payment'])->name('payment');
Route::post('/payment/process', [CatalogController::class, 'processPayment'])->name('payment.process');
Route::get('/orders', [CatalogController::class, 'myOrders'])->name('orders.index');

use App\Http\Controllers\AdminController;

// Admin Auth Routes
Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login.post');
Route::post('/admin/logout', [AuthController::class, 'adminLogout'])->name('admin.logout');

Route::prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/products', [AdminController::class, 'products'])->name('admin.products');
    Route::get('/orders', [AdminController::class, 'orders'])->name('admin.orders');
    Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
    Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
    
    Route::get('/orders/{id}', [AdminController::class, 'showOrder'])->name('admin.orders.show');
    Route::post('/orders/{id}/confirm', [AdminController::class, 'confirmOrder'])->name('admin.orders.confirm');
    Route::post('/products', [AdminController::class, 'storeProduct'])->name('admin.products.store');
    Route::put('/products/{id}', [AdminController::class, 'updateProduct'])->name('admin.products.update');
    Route::delete('/products/{id}', [AdminController::class, 'deleteProduct'])->name('admin.products.delete');
});