<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Treasury extends Model
{
    /** @use HasFactory<\Database\Factories\TreasuryFactory> */
    use HasFactory;

    public const TYPES = ['bank', 'cash'];

    protected $fillable = ['name', 'slug', 'type', 'opening_balance', 'is_active', 'sort_order', 'notes'];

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

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    public function getTypeLabelAttribute(): string
    {
        return $this->type === 'bank' ? __('مصرف') : __('كاش');
    }

    public function getIconAttribute(): string
    {
        return $this->type === 'bank' ? 'bank' : 'wallet';
    }

    public function totalLyd(): float
    {
        return round($this->payments->sum(fn (Payment $payment) => $payment->lydAmount()), 2);
    }

    public function totalUsd(): float
    {
        return round($this->payments->sum(fn (Payment $payment) => $payment->usdAmount()), 2);
    }

    public function balanceLyd(): float
    {
        return round((float) $this->opening_balance + $this->totalLyd(), 2);
    }
}
