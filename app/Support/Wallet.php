<?php

namespace App\Support;

use App\Models\Order;
use App\Models\User;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Closed-loop prepaid balance, usable only for purchases on this website.
 * One balance per currency (INR, USD). Every change is written to the ledger.
 */
class Wallet
{
    public static function enabled(): bool
    {
        return setting('wallet_enabled') === '1';
    }

    public static function column(string $currency): string
    {
        return $currency === 'USD' ? 'wallet_usd' : 'wallet_inr';
    }

    public static function balance(User $user, string $currency): float
    {
        return (float) $user->{self::column($currency)};
    }

    public static function credit(User $user, string $currency, float $amount, string $source, ?Order $order = null, ?string $note = null, ?int $by = null): WalletTransaction
    {
        return self::move($user, $currency, round($amount, 2), 'credit', $source, $order, $note, $by);
    }

    /** @throws RuntimeException when the balance is too low */
    public static function debit(User $user, string $currency, float $amount, string $source, ?Order $order = null, ?string $note = null, ?int $by = null): WalletTransaction
    {
        return self::move($user, $currency, round($amount, 2), 'debit', $source, $order, $note, $by);
    }

    private static function move(User $user, string $currency, float $amount, string $type, string $source, ?Order $order, ?string $note, ?int $by): WalletTransaction
    {
        if ($amount <= 0) {
            throw new RuntimeException('Amount must be greater than zero.');
        }

        return DB::transaction(function () use ($user, $currency, $amount, $type, $source, $order, $note, $by) {
            $column = self::column($currency);
            $locked = User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            $balance = round((float) $locked->{$column} + ($type === 'credit' ? $amount : -$amount), 2);
            if ($balance < 0) {
                throw new RuntimeException('Insufficient wallet balance.');
            }
            $locked->forceFill([$column => $balance])->save();
            $user->setAttribute($column, $balance);

            return WalletTransaction::create([
                'user_id' => $user->id, 'currency' => $currency, 'type' => $type, 'amount' => $amount, 'balance_after' => $balance,
                'source' => $source, 'order_id' => $order?->id, 'note' => $note, 'created_by' => $by,
            ]);
        });
    }
}
