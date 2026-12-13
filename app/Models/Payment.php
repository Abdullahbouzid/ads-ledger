<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    /** @use HasFactory<\Database\Factories\PaymentFactory> */
    use HasFactory;

    public const CURRENCIES = ['USD', 'LYD'];

    protected $fillable = ['brand_id', 'treasury_id', 'label', 'amount', 'currency', 'exchange_rate', 'paid_at', 'note'];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'exchange_rate' => 'decimal:4',
            'paid_at' => 'date',
        ];
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function treasury(): BelongsTo
    {
        return $this->belongsTo(Treasury::class);
    }

    public function scopeBetween(Builder $query, ?string $from, ?string $to): Builder
    {
        return $query
            ->when($from, fn (Builder $q) => $q->whereDate('paid_at', '>=', $from))
            ->when($to, fn (Builder $q) => $q->whereDate('paid_at', '<=', $to));
    }

    /** Rate locked in when the payment was recorded. */
    public function rate(): float
    {
        return (float) ($this->exchange_rate ?: Setting::exchangeRate());
    }

    public function usdAmount(?float $rate = null): float
    {
        $rate = $rate ?: $this->rate();
        $amount = (float) $this->amount;

        return round($this->currency === 'LYD' ? $amount / max($rate, 0.0001) : $amount, 2);
    }

    public function lydAmount(?float $rate = null): float
    {
        $rate = $rate ?: $this->rate();
        $amount = (float) $this->amount;

        return round($this->currency === 'LYD' ? $amount : $amount * $rate, 2);
    }
}
