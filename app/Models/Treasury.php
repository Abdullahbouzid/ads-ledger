<?php

namespace App\Models;

use Database\Factories\TreasuryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class Treasury extends Model
{
    /** @use HasFactory<TreasuryFactory> */
    use HasFactory;

    public const TYPES = ['bank', 'cash'];

    public const CURRENCIES = ['USD', 'LYD'];

    protected $fillable = ['name', 'slug', 'type', 'currency', 'opening_balance', 'is_active', 'sort_order', 'notes'];

    protected function casts(): array
    {
        return [
            'opening_balance' => 'decimal:2',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Treasury $treasury): void {
            $treasury->currency ??= $treasury->type === 'cash' ? 'LYD' : 'USD';

            if (blank($treasury->slug)) {
                $base = Str::slug($treasury->name) ?: 'treasury-'.Str::lower(Str::random(6));
                $slug = $base;
                $suffix = 2;

                while (static::query()
                    ->where('slug', $slug)
                    ->when($treasury->id, fn ($query) => $query->whereKeyNot($treasury->id))
                    ->exists()
                ) {
                    $slug = $base.'-'.$suffix++;
                }

                $treasury->slug = $slug;
            }
        });
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /** Payments whose dinar value lands in this treasury. */
    public function settlementPayments(): HasMany
    {
        return $this->hasMany(Payment::class, 'settlement_treasury_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(TreasuryTransaction::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    public function scopeInCurrency($query, ?string $currency)
    {
        return $query->when($currency, fn ($q) => $q->where('currency', $currency));
    }

    public function getTypeLabelAttribute(): string
    {
        return $this->type === 'bank' ? __('مصرف') : __('كاش');
    }

    public function getIconAttribute(): string
    {
        return $this->type === 'bank' ? 'bank' : 'wallet';
    }

    public function isUsd(): bool
    {
        return $this->currency !== 'LYD';
    }

    public function getCurrencyLabelAttribute(): string
    {
        return $this->isUsd() ? __('دولار أمريكي (USD)') : __('دينار ليبي (LYD)');
    }

    public function getCurrencyShortAttribute(): string
    {
        return $this->isUsd() ? 'USD' : 'LYD';
    }

    /** Format an amount the way this treasury is denominated. */
    public function money(float|int|string|null $amount): string
    {
        return $this->isUsd() ? usd($amount) : lyd($amount);
    }

    public function convert(float $amount, ?string $from = null, ?string $to = null): float
    {
        $from ??= $this->currency;
        $to ??= $this->currency;

        if ($from === $to) {
            return round($amount, 2);
        }

        $rate = max(Setting::exchangeRate(), 0.0001);

        return $from === 'LYD' ? round($amount / $rate, 2) : round($amount * $rate, 2);
    }

    /** Amount of a movement expressed in $currency (defaults to the treasury's own). */
    public function amountOf(TreasuryTransaction $transaction, ?string $currency = null): float
    {
        $currency ??= $this->currency;

        return $currency === 'LYD' ? $transaction->lydAmount() : $transaction->usdAmount();
    }

    public function opening(?string $currency = null): float
    {
        return $this->convert((float) $this->opening_balance, $this->currency, $currency ?? $this->currency);
    }

    public function deposits(?string $currency = null): float
    {
        return round($this->transactions->filter->is_deposit->sum(fn (TreasuryTransaction $tx) => $this->amountOf($tx, $currency)), 2);
    }

    public function withdrawals(?string $currency = null): float
    {
        return round($this->transactions->reject->is_deposit->sum(fn (TreasuryTransaction $tx) => $this->amountOf($tx, $currency)), 2);
    }

    public function balance(?string $currency = null): float
    {
        $currency ??= $this->currency;

        return round($this->opening($currency) + $this->deposits($currency) - $this->withdrawals($currency), 2);
    }

    public function balanceUsd(): float
    {
        return $this->balance('USD');
    }

    public function balanceLyd(): float
    {
        return $this->balance('LYD');
    }

    /** Payments recorded against this treasury (card side). */
    public function collectedUsd(): float
    {
        return round($this->payments->sum(fn (Payment $payment) => $payment->usdAmount()), 2);
    }

    public function collectedLyd(): float
    {
        return round($this->payments->sum(fn (Payment $payment) => $payment->lydAmount()), 2);
    }

    public function monthDeposits(?string $currency = null): float
    {
        return $this->monthTotals($currency)->deposits;
    }

    public function monthWithdrawals(?string $currency = null): float
    {
        return $this->monthTotals($currency)->withdrawals;
    }

    /** نشطة · موقوفة · رصيد سالب */
    public function getStatusAttribute(): string
    {
        if (! $this->is_active) {
            return 'inactive';
        }

        return $this->balance() < 0 ? 'negative' : 'active';
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'inactive' => __('موقوفة'),
            'negative' => __('رصيد سالب'),
            default => __('نشطة'),
        };
    }

    public function getStatusToneAttribute(): string
    {
        return match ($this->status) {
            'inactive' => 'badge-gray',
            'negative' => 'badge-red',
            default => 'badge-green',
        };
    }

    /** Charge/deduct totals for a calendar month (defaults to the current one). */
    private function monthTotals(?string $currency = null, ?Carbon $month = null): object
    {
        $month ??= Carbon::now();
        $start = $month->copy()->startOfMonth()->toDateString();
        $end = $month->copy()->endOfMonth()->toDateString();

        $rows = $this->transactions
            ->where('occurred_at', '>=', $start)
            ->where('occurred_at', '<=', $end);

        return (object) [
            'deposits' => round($rows->filter->is_deposit->sum(fn (TreasuryTransaction $tx) => $this->amountOf($tx, $currency)), 2),
            'withdrawals' => round($rows->reject->is_deposit->sum(fn (TreasuryTransaction $tx) => $this->amountOf($tx, $currency)), 2),
        ];
    }
}
