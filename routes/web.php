<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\MembershipController as AdminMembershipController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PageSectionController as AdminPageSectionController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\PromotionController as AdminPromotionController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\RoleController as AdminRoleController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\SimController as AdminSimController;
use App\Http\Controllers\Admin\SupportController as AdminSupportController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\WarehouseController as AdminWarehouseController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\ChatWidgetController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PromotionController;
use App\Http\Controllers\SupportController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/sim', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/sim/{sim}', [CatalogController::class, 'show'])->name('catalog.show');
Route::get('/tin-tuc', [NewsController::class, 'index'])->name('news.index');
Route::get('/tin-tuc/{post}', [NewsController::class, 'show'])->name('news.show');
Route::get('/khuyen-mai', [PromotionController::class, 'index'])->name('promotions.index');
Route::get('/khuyen-mai/{promotion}', [PromotionController::class, 'show'])->name('promotions.show');
Route::get('/ho-tro', [SupportController::class, 'create'])->name('support.create');
Route::post('/ho-tro', [SupportController::class, 'store'])->middleware('throttle:checkout')->name('support.store');
Route::prefix('chat')->name('chat.')->middleware('throttle:chat')->group(function (): void {
    Route::get('/session', [ChatWidgetController::class, 'session'])->name('session');
    Route::post('/start', [ChatWidgetController::class, 'start'])->name('start');
    Route::get('/messages', [ChatWidgetController::class, 'messages'])->name('messages');
    Route::post('/messages', [ChatWidgetController::class, 'send'])->name('send');
});

Route::get('/gio-hang', [CartController::class, 'index'])->name('cart.index');
Route::post('/gio-hang/{sim}', [CartController::class, 'store'])->name('cart.store');
Route::delete('/gio-hang', [CartController::class, 'clear'])->name('cart.clear');
Route::delete('/gio-hang/{sim}', [CartController::class, 'destroy'])->name('cart.destroy');

Route::middleware('guest')->group(function (): void {
    Route::get('/dang-nhap', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/dang-nhap', [AuthController::class, 'login'])->middleware('throttle:login')->name('login.store');
    Route::get('/dang-ky', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/dang-ky', [AuthController::class, 'register'])->name('register.store');
    Route::get('/quen-mat-khau', [PasswordResetController::class, 'requestForm'])->name('password.request');
    Route::post('/quen-mat-khau', [PasswordResetController::class, 'sendLink'])->middleware('throttle:password-reset')->name('password.email');
    Route::get('/dat-lai-mat-khau/{token}', [PasswordResetController::class, 'resetForm'])->name('password.reset');
    Route::post('/dat-lai-mat-khau', [PasswordResetController::class, 'reset'])->middleware('throttle:password-reset')->name('password.store');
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
    Route::get('/ho-so', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/ho-so', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/mat-khau', [ProfileController::class, 'password'])->name('password.update');
    Route::get('/dia-chi', [AddressController::class, 'index'])->name('addresses.index');
    Route::post('/dia-chi', [AddressController::class, 'store'])->name('addresses.store');
    Route::put('/dia-chi/{address}', [AddressController::class, 'update'])->name('addresses.update');
    Route::delete('/dia-chi/{address}', [AddressController::class, 'destroy'])->name('addresses.destroy');
    Route::get('/don-hang/{order}', [AccountController::class, 'show'])->name('orders.show');
    Route::get('/lich-su-dang-nhap', [AccountController::class, 'loginHistory'])->name('login-history');
    Route::get('/thanh-vien', [AccountController::class, 'membership'])->name('membership');
    Route::get('/ho-tro', [SupportController::class, 'index'])->name('support.index');
    Route::get('/ho-tro/{conversation}', [SupportController::class, 'show'])->name('support.show');
    Route::post('/ho-tro/{conversation}', [SupportController::class, 'reply'])->name('support.reply');
    Route::get('/thong-bao', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/thong-bao/{notification}', [NotificationController::class, 'read'])->name('notifications.read');
    Route::patch('/thong-bao', [NotificationController::class, 'readAll'])->name('notifications.read-all');
    Route::put('/thong-bao/tuy-chon', [NotificationController::class, 'preferences'])->name('notifications.preferences');
});

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', AdminDashboardController::class)->middleware('permission:dashboard.view')->name('dashboard');
    Route::get('notifications', [AdminNotificationController::class, 'index'])->middleware('permission:dashboard.view')->name('notifications.index');
    Route::patch('notifications', [AdminNotificationController::class, 'readAll'])->middleware('permission:dashboard.view')->name('notifications.read-all');
    Route::patch('notifications/{notification}', [AdminNotificationController::class, 'read'])->middleware('permission:dashboard.view')->name('notifications.read');

    Route::resource('sims', AdminSimController::class)
        ->middlewareFor(['index', 'show'], 'permission:sims.view')
        ->middlewareFor(['create', 'store'], 'permission:sims.create')
        ->middlewareFor(['edit', 'update'], 'permission:sims.update')
        ->middlewareFor('destroy', 'permission:sims.delete');

    Route::get('orders', [AdminOrderController::class, 'index'])->middleware('permission:orders.view')->name('orders.index');
    Route::get('orders/{order}', [AdminOrderController::class, 'show'])->middleware('permission:orders.view')->name('orders.show');
    Route::put('orders/{order}', [AdminOrderController::class, 'update'])->middleware('permission:orders.update')->name('orders.update');

    Route::get('warehouses', [AdminWarehouseController::class, 'index'])->middleware('permission:warehouses.view')->name('warehouses.index');
    Route::post('warehouses', [AdminWarehouseController::class, 'store'])->middleware('permission:warehouses.manage')->name('warehouses.store');
    Route::put('warehouses/{warehouse}', [AdminWarehouseController::class, 'update'])->middleware('permission:warehouses.manage')->name('warehouses.update');

    Route::get('users', [AdminUserController::class, 'index'])->middleware('permission:users.view')->name('users.index');
    Route::put('users/{user}', [AdminUserController::class, 'update'])->middleware('permission:users.update')->name('users.update');
    Route::post('users/{user}/password-reset', [AdminUserController::class, 'passwordReset'])
        ->middleware(['permission:users.update', 'throttle:password-reset'])
        ->name('users.password-reset');

    Route::resource('posts', AdminPostController::class)->except('show')
        ->middlewareFor(['index'], 'permission:news.view')
        ->middlewareFor(['create', 'store', 'edit', 'update', 'destroy'], 'permission:news.manage');
    Route::resource('promotions', AdminPromotionController::class)->except('show')
        ->middlewareFor(['index'], 'permission:promotions.view')
        ->middlewareFor(['create', 'store', 'edit', 'update', 'destroy'], 'permission:promotions.manage');
    Route::resource('page-sections', AdminPageSectionController::class)->except('show')
        ->middlewareFor(['index'], 'permission:cms.view')
        ->middlewareFor(['create', 'store', 'edit', 'update', 'destroy'], 'permission:cms.manage');

    Route::get('memberships', [AdminMembershipController::class, 'index'])->middleware('permission:memberships.view')->name('memberships.index');
    Route::put('memberships/tiers/{tier}', [AdminMembershipController::class, 'updateTier'])->middleware('permission:memberships.manage')->name('memberships.tiers.update');
    Route::post('memberships/{membership}/points', [AdminMembershipController::class, 'adjustPoints'])->middleware('permission:memberships.manage')->name('memberships.points');

    Route::get('support', [AdminSupportController::class, 'index'])->middleware('permission:support.view')->name('support.index');
    Route::get('support/{conversation}', [AdminSupportController::class, 'show'])->middleware('permission:support.view')->name('support.show');
    Route::get('support/{conversation}/messages', [AdminSupportController::class, 'messages'])->middleware('permission:support.view')->name('support.messages');
    Route::put('support/{conversation}', [AdminSupportController::class, 'update'])->middleware('permission:support.manage')->name('support.update');
    Route::post('support/{conversation}/reply', [AdminSupportController::class, 'reply'])->middleware('permission:support.reply')->name('support.reply');
    Route::post('support/{conversation}/password-reset', [AdminSupportController::class, 'sendPasswordReset'])
        ->middleware(['permission:users.update', 'permission:support.reply', 'throttle:password-reset'])
        ->name('support.password-reset');

    Route::resource('roles', AdminRoleController::class)->except('show')
        ->middlewareFor('index', 'permission:roles.view')
        ->middlewareFor(['create', 'store', 'edit', 'update', 'destroy'], 'permission:roles.manage');

    Route::get('reports', [AdminReportController::class, 'index'])->middleware('permission:reports.view')->name('reports.index');
    Route::get('reports/export', [AdminReportController::class, 'export'])->middleware('permission:reports.view')->name('reports.export');

    Route::get('settings', [AdminSettingController::class, 'index'])->middleware('permission:settings.view')->name('settings.index');
    Route::put('settings', [AdminSettingController::class, 'update'])->middleware('permission:settings.manage')->name('settings.update');
});
