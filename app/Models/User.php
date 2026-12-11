<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'phone', 'account_type', 'company', 'gstin', 'country', 'password'];

    public function isBusiness(): bool
    {
        return $this->account_type === 'business';
    }

    protected $hidden = ['password', 'remember_token', 'otp_hash'];

    /** Defaults for a model that has not been reloaded from the database yet. */
    protected $attributes = ['is_active' => true, 'two_factor_enabled' => false];

    public function hasVerifiedEmail(): bool
    {
        return $this->email_verified_at !== null;
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'is_active' => 'boolean',
            'two_factor_enabled' => 'boolean',
            'otp_expires_at' => 'datetime',
            'otp_sent_at' => 'datetime',
            'wallet_inr' => 'decimal:2',
            'wallet_usd' => 'decimal:2',
        ];
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function walletTransactions(): HasMany
    {
        return $this->hasMany(WalletTransaction::class);
    }
}
