<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Plan extends Model
{
    protected $fillable = [
        'category_id', 'name', 'slug', 'tagline', 'billing', 'price_inr', 'price_usd',
        'yearly_price_inr', 'yearly_price_usd', 'features', 'delivery', 'is_popular', 'is_active', 'sort',
    ];

    protected function casts(): array
    {
        return [
            'features' => 'array',
            'is_popular' => 'boolean',
            'is_active' => 'boolean',
            'price_inr' => 'decimal:2',
            'price_usd' => 'decimal:2',
            'yearly_price_inr' => 'decimal:2',
            'yearly_price_usd' => 'decimal:2',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function isSubscription(): bool
    {
        return $this->billing === 'subscription';
    }

    /** Cycles a customer may buy this plan on. */
    public function cycles(): array
    {
        if (! $this->isSubscription()) {
            return ['one_time'];
        }

        return $this->yearly_price_inr !== null && $this->yearly_price_usd !== null ? ['monthly', 'yearly'] : ['monthly'];
    }

    /** Server-side price lookup: never trust a price sent by the browser. */
    public function priceFor(string $currency, string $cycle): ?float
    {
        if (! in_array($cycle, $this->cycles(), true)) {
            return null;
        }
        $field = ($cycle === 'yearly' ? 'yearly_price_' : 'price_').strtolower($currency);
        $value = $this->{$field} ?? null;

        return $value === null ? null : (float) $value;
    }

    /** Yearly saving in percent compared with paying monthly for 12 months. */
    public function yearlySaving(): ?int
    {
        if (! in_array('yearly', $this->cycles(), true) || (float) $this->price_inr <= 0) {
            return null;
        }

        return (int) round(100 - ((float) $this->yearly_price_inr / ((float) $this->price_inr * 12)) * 100);
    }
}
