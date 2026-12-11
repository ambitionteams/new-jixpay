<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\Order;
use App\Models\User;

/** CSV downloads of orders, customers and enquiries (opens in Excel). */
class ExportController extends Controller
{
    public function __invoke(string $type)
    {
        [$headers, $rows] = match ($type) {
            'orders' => [
                ['Order', 'Invoice', 'Type', 'Date', 'Customer', 'Email', 'Item', 'Cycle', 'Currency', 'Subtotal', 'Tax', 'Total', 'Status', 'Gateway', 'Payment ID', 'Paid at', 'Company', 'GSTIN', 'City', 'State', 'Country'],
                Order::with('user')->latest()->cursor()->map(fn ($o) => [
                    $o->number, $o->invoice_number, $o->kind === 'wallet_topup' ? 'Wallet recharge' : 'Plan', $o->created_at, $o->billing['name'] ?? $o->user?->name, $o->billing['email'] ?? $o->user?->email, $o->item_name, $o->cycleLabel(),
                    $o->currency, $o->subtotal, $o->tax, $o->total, $o->status, $o->gateway, $o->gateway_payment_id, $o->paid_at,
                    $o->billing['company'] ?? '', $o->billing['gstin'] ?? '', $o->billing['city'] ?? '', $o->billing['state'] ?? '', $o->billing['country'] ?? '',
                ]),
            ],
            'customers' => [
                ['Name', 'Email', 'Phone', 'Account type', 'Company', 'GSTIN', 'Joined', 'Orders', 'Wallet INR', 'Wallet USD', 'Email verified', '2-step', 'Status'],
                User::where('is_admin', false)->withCount('orders')->latest()->cursor()->map(fn ($u) => [
                    $u->name, $u->email, $u->phone, $u->account_type, $u->company, $u->gstin, $u->created_at, $u->orders_count, $u->wallet_inr, $u->wallet_usd, $u->email_verified_at ? 'Yes' : 'No', $u->two_factor_enabled ? 'On' : 'Off', $u->is_active ? 'Active' : 'Suspended',
                ]),
            ],
            default => [
                ['Received', 'Name', 'Email', 'Phone', 'Company', 'Interest', 'Budget', 'Status', 'Message'],
                Enquiry::latest()->cursor()->map(fn ($e) => [
                    $e->created_at, $e->name, $e->email, $e->phone, $e->company, $e->interest, $e->budget, $e->status, $e->message,
                ]),
            ],
        };

        return response()->streamDownload(function () use ($headers, $rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel shows ₹ correctly
            fputcsv($out, $headers);
            foreach ($rows as $row) {
                // Neutralise spreadsheet formula injection
                fputcsv($out, array_map(fn ($v) => is_string($v) && preg_match('/^[=+\-@]/', $v) ? "'".$v : $v, array_map(fn ($v) => (string) $v, $row)));
            }
            fclose($out);
        }, $type.'-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
