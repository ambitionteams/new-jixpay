<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PaymentLinkController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\WalletController;
use Illuminate\Support\Facades\Route;

// Public website
Route::controller(SiteController::class)->group(function () {
    Route::get('/', 'home');
    Route::get('/solutions', 'solutions');
    Route::get('/products/{slug}', fn (string $slug) => app(SiteController::class)->category('product', $slug));
    Route::get('/services/{slug}', fn (string $slug) => app(SiteController::class)->category('service', $slug));
    Route::get('/pricing', 'pricing');
    Route::get('/about', 'about');
    Route::get('/contact', 'contact');
    Route::post('/contact', 'sendEnquiry')->middleware('throttle:5,10');
    Route::get('/legal', 'legal');
    Route::post('/currency', 'currency');
    Route::get('/sitemap.xml', 'sitemap');
    Route::get('/robots.txt', 'robots');
});
foreach (['privacy-policy', 'terms-and-conditions', 'refund-policy', 'cancellation-policy', 'shipping-and-delivery-policy', 'pricing-policy', 'cookie-policy', 'disclaimer'] as $policy) {
    Route::get('/'.$policy, fn () => app(SiteController::class)->page($policy));
}

// Customer authentication & password reset
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/register', [AuthController::class, 'showRegister']);
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:6,1');
    Route::get('/forgot-password', [PasswordResetController::class, 'request'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'email'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password', [PasswordResetController::class, 'edit'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'update'])->middleware('throttle:10,1')->name('password.update');
    Route::post('/reset-password/resend', [PasswordResetController::class, 'resend'])->middleware('throttle:4,1');
    // Administrator sign-in lives on its own secret path (ADMIN_PATH)
    // Email verification and 2-step sign-in codes (the user is not signed in yet)
    Route::get('/verify-email', [AuthController::class, 'showCode']);
    Route::post('/verify-email', [AuthController::class, 'verifyCode'])->middleware('throttle:10,1');
    Route::post('/verify-email/resend', [AuthController::class, 'resendCode'])->middleware('throttle:4,1');
    Route::get('/two-factor', [AuthController::class, 'showCode']);
    Route::post('/two-factor', [AuthController::class, 'verifyCode'])->middleware('throttle:10,1');
    Route::post('/two-factor/resend', [AuthController::class, 'resendCode'])->middleware('throttle:4,1');
    Route::get('/'.admin_path().'/login', [AuthController::class, 'showAdminLogin']);
    Route::post('/'.admin_path().'/login', [AuthController::class, 'adminLogin'])->middleware('throttle:5,1');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');

// Cart (no login needed — sign-in is asked for at checkout)
Route::get('/cart', [CartController::class, 'index']);
Route::get('/cart/add/{plan:slug}', [CartController::class, 'add'])->middleware('throttle:60,1');
Route::patch('/cart/{plan}', [CartController::class, 'update']);
Route::delete('/cart/{plan}', [CartController::class, 'remove']);
Route::get('/checkout/{plan:slug}', [CheckoutController::class, 'buyNow']);

// Customer area & checkout
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AccountController::class, 'dashboard']);
    Route::get('/profile', [AccountController::class, 'profile']);
    Route::put('/profile', [AccountController::class, 'updateProfile']);
    Route::get('/orders/{order}', [AccountController::class, 'order']);
    Route::get('/orders/{order}/invoice', [AccountController::class, 'invoice']);
    Route::get('/invoices', [AccountController::class, 'invoices']);
    Route::get('/services', [AccountController::class, 'services']);
    Route::get('/orders', [AccountController::class, 'orders']);
    Route::get('/settings', [AccountController::class, 'settings']);
    Route::put('/settings/password', [AccountController::class, 'updatePassword'])->middleware('throttle:6,1');
    Route::put('/settings/two-factor', [AccountController::class, 'twoFactor'])->middleware('throttle:6,1');
    Route::get('/support', [AccountController::class, 'support']);
    Route::get('/wallet', [WalletController::class, 'index']);
    Route::post('/wallet/recharge', [WalletController::class, 'recharge'])->middleware('throttle:10,1');
    Route::get('/checkout', [CheckoutController::class, 'show']);
    Route::post('/checkout', [CheckoutController::class, 'store'])->middleware('throttle:10,1');
    Route::post('/orders/{order}/pay', [PaymentController::class, 'pay'])->middleware('throttle:10,1');
    Route::get('/payments/stripe/return', [PaymentController::class, 'stripeReturn']);
    Route::get('/payments/cashfree/return', [PaymentController::class, 'cashfreeReturn']);
    Route::post('/payments/razorpay/verify', [PaymentController::class, 'razorpayVerify'])->middleware('throttle:20,1');
});

// Public payment links from the old site: /go (any amount) and /lite, /plus … /cosmos (fixed plans)
Route::get('/go', [PaymentLinkController::class, 'go']);
Route::get('/{plan}', [PaymentLinkController::class, 'showPlan'])
    ->whereIn('plan', array_keys(PaymentLinkController::PLANS));
Route::post('/payment/create-order', [PaymentLinkController::class, 'createOrder'])->middleware('throttle:20,1');

// Payment webhooks (signature-verified, CSRF-exempt in bootstrap/app.php)
Route::post('/webhooks/stripe', [PaymentController::class, 'stripeWebhook']);
Route::post('/webhooks/cashfree', [PaymentController::class, 'cashfreeWebhook']);
Route::post('/webhooks/razorpay', [PaymentController::class, 'razorpayWebhook']);

// Administration
Route::prefix(admin_path())->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', Admin\DashboardController::class);
    Route::resource('categories', Admin\CategoryController::class)->except('show');
    Route::resource('plans', Admin\PlanController::class)->except('show');
    Route::patch('plans/{plan}/toggle', [Admin\PlanController::class, 'toggle']);
    Route::get('orders', [Admin\OrderController::class, 'index']);
    Route::get('orders/{order}', [Admin\OrderController::class, 'show']);
    Route::put('orders/{order}', [Admin\OrderController::class, 'update']);
    Route::resource('users', Admin\UserController::class);
    Route::post('users/{user}/wallet', [Admin\UserController::class, 'wallet']);
    Route::redirect('customers', 'users');
    Route::resource('enquiries', Admin\EnquiryController::class)->only(['index', 'show', 'update', 'destroy']);
    Route::get('pages', [Admin\PageController::class, 'index']);
    Route::get('pages/{page}/edit', [Admin\PageController::class, 'edit']);
    Route::put('pages/{page}', [Admin\PageController::class, 'update']);
    Route::get('settings', [Admin\SettingController::class, 'edit']);
    Route::put('settings', [Admin\SettingController::class, 'update']);
    Route::post('settings/test-mail', [Admin\SettingController::class, 'testMail'])->middleware('throttle:6,1');
    Route::put('password', [Admin\SettingController::class, 'password']);
    Route::get('export/{type}', Admin\ExportController::class)->whereIn('type', ['orders', 'customers', 'enquiries']);
});
