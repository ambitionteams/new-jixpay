<?php

use App\Http\Controllers\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('shop.home', ['plans' => DB::table('plans')->orderBy('id')->get()]));
Route::get('/media/studio-desk.jpg', fn () => response()->file(resource_path('studio-desk.jpg'), ['Cache-Control' => 'public, max-age=86400']))->withoutMiddleware('web');
Route::get('/brand/jixpay.svg', fn () => response()->view('shop.mark')->header('Content-Type', 'image/svg+xml'))->withoutMiddleware('web');
Route::get('/pricing', [Store::class, 'catalog']);
Route::view('/services', 'shop.services');
Route::view('/process', 'shop.process');
Route::get('/services/{slug}', function (string $slug) {
    $tracks = config('offers') + config('studio');
    abort_unless(isset($tracks[$slug]), 404);
    return view('shop.track', ['slug' => $slug, 'track' => $tracks[$slug], 'plan' => isset($tracks[$slug]['name']) ? DB::table('plans')->where('name', $tracks[$slug]['name'])->first() : null]);
});
Route::post('/currency', function (Request $request) {
    session($request->validate(['currency' => 'required|in:USD,INR,EUR']));

    return back();
});
Route::middleware('guest')->group(function () {
    foreach (['register', 'login'] as $page) {
        Route::view('/'.$page, 'shop.auth', ['page' => $page])->name($page);
        Route::post('/'.$page, [Store::class, $page])->middleware('throttle:8,1');
    }
});
Route::get('/cart', [Store::class, 'cart']);
Route::post('/cart', [Store::class, 'changeCart']);
Route::middleware('auth')->group(function () {
    Route::post('/checkout', [Store::class, 'checkout']);
    Route::get('/orders/{id}', fn (int $id) => view('shop.order', ['order' => DB::table('orders')->where('user_id', Auth::id())->where('id', $id)->firstOrFail()]));
    Route::get('/account', fn () => view('shop.account', ['orders' => DB::table('orders')->where('user_id', Auth::id())->latest('id')->get(), 'balances' => DB::table('credits')->where('user_id', Auth::id())->selectRaw('currency, SUM(amount) as balance')->groupBy('currency')->get()]));
    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    });
});
