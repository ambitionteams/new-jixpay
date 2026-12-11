<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with('user')
            ->when($request->query('status'), fn ($q, $s) => $q->where('status', $s))
            ->when($request->query('q'), fn ($q, $term) => $q->where(fn ($w) => $w
                ->where('number', 'like', "%$term%")->orWhere('item_name', 'like', "%$term%")
                ->orWhereHas('user', fn ($u) => $u->where('email', 'like', "%$term%")->orWhere('name', 'like', "%$term%"))))
            ->latest()->paginate(20)->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'counts' => Order::selectRaw('status, COUNT(*) as c')->groupBy('status')->pluck('c', 'status'),
        ]);
    }

    public function show(Order $order)
    {
        return view('admin.orders.show', ['order' => $order->load('user', 'plan')]);
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => 'required|in:'.implode(',', Order::STATUSES),
            'admin_notes' => 'nullable|string|max:5000',
            'gateway_payment_id' => 'nullable|string|max:190',
        ]);
        if ($data['status'] === 'paid' && $order->status !== 'paid') {
            $order->markPaid($order->gateway ?? 'manual', $data['gateway_payment_id'] ?: $order->gateway_payment_id);
            unset($data['status']);
        }
        $order->update($data);

        return back()->with('status', 'Order '.$order->number.' updated.');
    }
}
