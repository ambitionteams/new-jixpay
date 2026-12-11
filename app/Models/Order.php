<?php

namespace App\Models;

use App\Support\Invoices;
use App\Support\Notify;
use App\Support\Wallet;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'number', 'kind', 'invoice_number', 'user_id', 'plan_id', 'item_name', 'cycle', 'currency', 'subtotal', 'tax_rate', 'tax', 'total',
        'status', 'gateway', 'gateway_order_id', 'gateway_payment_id', 'billing', 'admin_notes', 'paid_at', 'service_ends_at',
    ];

    public const STATUSES = ['pending', 'paid', 'failed', 'cancelled', 'refunded'];

    protected function casts(): array
    {
        return [
            'billing' => 'array',
            'paid_at' => 'datetime',
            'service_ends_at' => 'datetime',
            'subtotal' => 'decimal:2',
            'tax' => 'decimal:2',
            'total' => 'decimal:2',
            'tax_rate' => 'decimal:2',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'number';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function cycleLabel(): string
    {
        return ['monthly' => 'Monthly', 'yearly' => 'Yearly', 'one_time' => 'One-time', 'mixed' => 'Multiple plans'][$this->cycle] ?? ucfirst($this->cycle);
    }

    public static function endsAt(string $cycle, \Carbon\CarbonInterface $from): ?\Carbon\CarbonInterface
    {
        return match ($cycle) {
            'monthly' => $from->copy()->addMonth(),
            'yearly' => $from->copy()->addYear(),
            default => null,
        };
    }
    public function isTopup(): bool
    {
        return $this->kind === 'wallet_topup';
    }

    /**
     * Idempotent and race-safe: the row is locked, so a gateway return and a webhook arriving
     * together cannot both mark the order paid (or credit a wallet twice).
     * Assigns the next invoice number; a wallet recharge credits the wallet with the pre-tax amount.
     */
    public function markPaid(string $gateway, ?string $paymentId): bool
    {
        $done = DB::transaction(function () use ($gateway, $paymentId) {
            $fresh = self::whereKey($this->id)->lockForUpdate()->firstOrFail();
            if ($fresh->status === 'paid') {
                $this->setRawAttributes($fresh->getAttributes(), true);

                return false;
            }
            $now = now();
            $fresh->forceFill([
                'status' => 'paid',
                'gateway' => $gateway,
                'gateway_payment_id' => $paymentId,
                'paid_at' => $now,
                'invoice_number' => $fresh->invoice_number ?: Invoices::next(),
            ])->save();
            // Each plan in the order gets its own renewal date; the order keeps the earliest one.
            foreach ($fresh->items as $item) {
                $item->update(['service_ends_at' => self::endsAt($item->cycle, $now)]);
            }
            $fresh->forceFill(['service_ends_at' => $fresh->items()->whereNotNull('service_ends_at')->min('service_ends_at')
                ?? ($fresh->items()->exists() ? null : self::endsAt((string) $fresh->cycle, $now))])->save();
            if ($fresh->isTopup()) {
                Wallet::credit($fresh->user, $fresh->currency, (float) $fresh->subtotal, 'recharge', $fresh, 'Invoice '.$fresh->invoice_number);
            }
            $this->setRawAttributes($fresh->getAttributes(), true);

            return true;
        });
        if ($done) {
            DB::afterCommit(fn () => Notify::orderPaid($this));
        }

        return $done;
    }
}
