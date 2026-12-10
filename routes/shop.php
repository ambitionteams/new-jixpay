<?php

use App\Http\Controllers\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', [Store::class, 'catalog']);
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
