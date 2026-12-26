<?php

namespace App\Models;

use Database\Factories\TreasuryTransactionFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Money moved in or out of a treasury: شحن (deposit) or خصم (withdraw).
 */
class TreasuryTransaction extends Model
{
    /** @use HasFactory<TreasuryTransactionFactory> */
    use HasFactory;

    public const DEPOSIT = 'deposit';

    public const WITHDRAW = 'withdraw';

    public const TYPES = [self::DEPOSIT, self::WITHDRAW];

    public const CURRENCIES = ['USD', 'LYD'];

    public const SOURCE_MANUAL = 'manual';

    public const SOURCE_PAYMENT = 'payment';

    protected $fillable = [
        'treasury_id', 'payment_id', 'type', 'source',
        'amount', 'currency', 'exchange_rate', 'occurred_at', 'note',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'exchange_rate' => 'decimal:4',
            'occurred_at' => 'date',
        ];
    }

    public function treasury(): BelongsTo
    {
        return $this->belongsTo(Treasury::class);
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }

    public function getIsFromPaymentAttribute(): bool
    {
        return $this->payment_id !== null || $this->source === self::SOURCE_PAYMENT;
    }

    public function getSourceLabelAttribute(): string
    {
        return $this->is_from_payment ? __('من دفعة صفحة') : __('يدوي');
    }

    public function scopeBetween(Builder $query, ?string $from, ?string $to): Builder
    {
        return $query
            ->when($from, fn (Builder $q) => $q->whereDate('occurred_at', '>=', $from))
            ->when($to, fn (Builder $q) => $q->whereDate('occurred_at', '<=', $to));
    }

    public function scopeDeposits(Builder $query): Builder
    {
        return $query->where('type', self::DEPOSIT);
    }

    public function scopeWithdrawals(Builder $query): Builder
    {
        return $query->where('type', self::WITHDRAW);
    }

    public function rate(): float
    {
        return (float) ($this->exchange_rate ?: Setting::exchangeRate());
    }

    public function usdAmount(?float $rate = null): float
    {
        $rate = $rate ?: $this->rate();

        return round($this->currency === 'LYD' ? (float) $this->amount / max($rate, 0.0001) : (float) $this->amount, 2);
    }

    public function lydAmount(?float $rate = null): float
    {
        $rate = $rate ?: $this->rate();

        return round($this->currency === 'LYD' ? (float) $this->amount : (float) $this->amount * $rate, 2);
    }

    public function getIsDepositAttribute(): bool
    {
        return $this->type === self::DEPOSIT;
    }

    public function getTypeLabelAttribute(): string
    {
        return $this->is_deposit ? __('شحن') : __('خصم');
    }

    public function getTypeToneAttribute(): string
    {
        return $this->is_deposit ? 'badge-green' : 'badge-red';
    }

    public function getAmountLabelAttribute(): string
    {
        return $this->currency === 'LYD'
            ? lyd($this->amount)
            : usd($this->amount);
    }

    /** Short description shown in treasury ledgers. */
    public function getDescriptionAttribute(): string
    {
        if ($this->payment) {
            $brand = $this->payment->brand?->name ?? __('الحساب العام');

            return __('دفعة :brand — :label', ['brand' => $brand, 'label' => $this->payment->label]);
        }

        return (string) $this->note;
    }

    public function getSignedUsdAttribute(): float
    {
        return $this->is_deposit ? $this->usdAmount() : -$this->usdAmount();
    }
}
