<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\SimController as AdminSimController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\WarehouseController as AdminWarehouseController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/sim', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/sim/{sim}', [CatalogController::class, 'show'])->name('catalog.show');

Route::get('/gio-hang', [CartController::class, 'index'])->name('cart.index');
Route::post('/gio-hang/{sim}', [CartController::class, 'store'])->name('cart.store');
Route::delete('/gio-hang/{sim}', [CartController::class, 'destroy'])->name('cart.destroy');

Route::middleware('guest')->group(function (): void {
    Route::get('/dang-nhap', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/dang-nhap', [AuthController::class, 'login'])->middleware('throttle:login')->name('login.store');
    Route::get('/dang-ky', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/dang-ky', [AuthController::class, 'register'])->name('register.store');
});
Route::post('/dang-xuat', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/thanh-toan', [CheckoutController::class, 'create'])->name('checkout.create');
Route::post('/thanh-toan', [CheckoutController::class, 'store'])->middleware('throttle:checkout')->name('checkout.store');
Route::get('/don-hang/{order}/hoan-tat', [CheckoutController::class, 'success'])->name('orders.success');

Route::get('/payments/demo/{payment:request_id}', [PaymentController::class, 'demo'])->middleware('signed')->name('payments.demo.show');
Route::post('/payments/demo/{payment:request_id}', [PaymentController::class, 'demoComplete'])->middleware('signed')->name('payments.demo.complete');
Route::get('/payments/vnpay/return', [PaymentController::class, 'vnpayReturn'])->name('payments.vnpay.return');
Route::get('/payments/vnpay/ipn', [PaymentController::class, 'vnpayIpn'])->name('payments.vnpay.ipn');
Route::match(['get', 'post'], '/payments/momo/return', [PaymentController::class, 'momoReturn'])->name('payments.momo.return');
Route::post('/payments/momo/ipn', [PaymentController::class, 'momoIpn'])->name('payments.momo.ipn');

Route::middleware('auth')->prefix('tai-khoan')->name('account.')->group(function (): void {
    Route::get('/', [AccountController::class, 'index'])->name('index');
    Route::get('/don-hang/{order}', [AccountController::class, 'show'])->name('orders.show');
});

Route::middleware(['auth', 'role:admin,manager,sales,warehouse'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', AdminDashboardController::class)->name('dashboard');
    Route::resource('sims', AdminSimController::class);
    Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::put('orders/{order}', [AdminOrderController::class, 'update'])->name('orders.update');
    Route::get('warehouses', [AdminWarehouseController::class, 'index'])->name('warehouses.index');
    Route::post('warehouses', [AdminWarehouseController::class, 'store'])->name('warehouses.store');
    Route::put('warehouses/{warehouse}', [AdminWarehouseController::class, 'update'])->name('warehouses.update');

    Route::middleware('role:admin,manager')->group(function (): void {
        Route::get('users', [AdminUserController::class, 'index'])->name('users.index');
        Route::put('users/{user}', [AdminUserController::class, 'update'])->name('users.update');
        Route::get('settings', [AdminSettingController::class, 'index'])->name('settings.index');
        Route::put('settings', [AdminSettingController::class, 'update'])->name('settings.update');
    });
});
