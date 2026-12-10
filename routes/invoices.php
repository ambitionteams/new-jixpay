<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/admin/orders', fn () => view('shop.issue', ['orders' => DB::table('orders')->latest('id')->paginate(30)]))->middleware(['auth', 'can:manage-store']);
Route::post('/admin/invoices', function (Request $request) {
    $data = $request->validate(['order_id' => 'required|integer|exists:orders,id|unique:invoices', 'number' => 'required|string|max:16|unique:invoices', 'seller' => 'required|string|max:200', 'address' => 'required|string|max:500', 'seller_gstin' => 'nullable|regex:/^[0-9]{2}[A-Z0-9]{13}$/', 'sac' => 'required|digits_between:4,8', 'place' => 'required|string|max:150', 'cgst' => 'required|integer|min:0', 'sgst' => 'required|integer|min:0', 'igst' => 'required|integer|min:0', 'basis' => 'required|string|max:250']);
    $order = DB::table('orders')->find($data['order_id']);
    $tax = $data['cgst'] + $data['sgst'] + $data['igst'];
    abort_if($tax > $order->total || ($tax && ! $data['seller_gstin']) || ($data['igst'] && ($data['cgst'] || $data['sgst'])), 422, 'Review the tax breakdown.');
    DB::table('invoices')->insert(['order_id' => $order->id, 'number' => $data['number'], 'details' => json_encode($data), 'created_at' => now(), 'updated_at' => now()]);

    return back();
})->middleware(['auth', 'can:manage-store']);
Route::get('/invoices/{id}', function (int $id) {
    $invoice = DB::table('invoices')->where('order_id', $id)->firstOrFail();
    $order = DB::table('orders')->where('id', $id)->where('user_id', Auth::id())->firstOrFail();

    return view('shop.invoice', ['invoice' => $invoice, 'order' => $order, 'details' => json_decode($invoice->details)]);
})->middleware('auth');
