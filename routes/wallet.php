<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::post('/orders/{id}/credits', function (int $id) {
    DB::transaction(function () use ($id) {
        DB::table('users')->where('id', Auth::id())->lockForUpdate()->first();
        $order = DB::table('orders')->where('id', $id)->where('user_id', Auth::id())->lockForUpdate()->firstOrFail();
        if ($order->status === 'credit-paid') {
            return;
        }
        abort_unless($order->status === 'pending', 409);
        $balance = DB::table('credits')->where('user_id', Auth::id())->where('currency', $order->currency)->sum('amount');
        abort_if($balance < $order->total, 422, 'Insufficient service credits in this currency.');
        DB::table('credits')->insert(['user_id' => Auth::id(), 'currency' => $order->currency, 'amount' => -$order->total, 'reference' => 'order-'.$id, 'created_at' => now(), 'updated_at' => now()]);
        DB::table('orders')->where('id', $id)->update(['status' => 'credit-paid', 'updated_at' => now()]);
    });

    return redirect('/orders/'.$id);
})->middleware('auth');
