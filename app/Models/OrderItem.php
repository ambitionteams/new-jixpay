<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = ['order_id', 'plan_id', 'name', 'cycle', 'amount', 'service_ends_at'];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2', 'service_ends_at' => 'datetime'];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function cycleLabel(): string
    {
        return ['monthly' => 'Monthly', 'yearly' => 'Yearly', 'one_time' => 'One-time'][$this->cycle] ?? ucfirst($this->cycle);
    }
}
