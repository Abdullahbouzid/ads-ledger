<?php

namespace App\Models;

use Database\Factories\AdEntryFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdEntry extends Model
{
    /** @use HasFactory<AdEntryFactory> */
    use HasFactory;

    public const STATUS_ACTIVE = 'active';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_PAUSED = 'paused';

    public const STATUS_CANCELLED = 'cancelled';

    /** @var array<string, string> */
    public const STATUSES = [
        self::STATUS_ACTIVE => 'نشط',
        self::STATUS_COMPLETED => 'مكتمل',
        self::STATUS_PAUSED => 'متوقف',
        self::STATUS_CANCELLED => 'ملغي',
    ];

    /** @var array<string, string> */
    public const STATUS_TONES = [
        self::STATUS_ACTIVE => 'badge-blue',
        self::STATUS_COMPLETED => 'badge-green',
        self::STATUS_PAUSED => 'badge-amber',
        self::STATUS_CANCELLED => 'badge-red',
    ];

    protected $fillable = [
        'brand_id', 'title', 'url', 'budget', 'spent', 'exchange_rate', 'period_from', 'period_to', 'note', 'status',
    ];

    protected function casts(): array
    {
        return [
            'budget' => 'decimal:2',
            'spent' => 'decimal:2',
            'exchange_rate' => 'decimal:4',
            'period_from' => 'date',
            'period_to' => 'date',
        ];
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function scopeBetween(Builder $query, ?string $from, ?string $to): Builder
    {
        return $query
            ->when($from, fn (Builder $q) => $q->whereDate('period_from', '>=', $from))
            ->when($to, fn (Builder $q) => $q->whereDate('period_from', '<=', $to));
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (blank($term)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term): void {
            $q->where('title', 'like', "%{$term}%")
                ->orWhere('url', 'like', "%{$term}%")
                ->orWhere('note', 'like', "%{$term}%");
        });
    }

    public function scopeStatus(Builder $query, ?string $status): Builder
    {
        return $query->when($status, fn (Builder $q) => $q->where('status', $status));
    }

    /** Exchange rate locked in when the ad was created. */
    public function rate(): float
    {
        return (float) ($this->exchange_rate ?: Setting::exchangeRate());
    }

    public function spentLyd(): float
    {
        return round((float) $this->spent * $this->rate(), 2);
    }

    public function budgetLyd(): float
    {
        return round((float) $this->budget * $this->rate(), 2);
    }

    public function getStatusLabelAttribute(): string
    {
        return __(self::STATUSES[$this->status] ?? self::STATUSES[self::STATUS_ACTIVE]);
    }

    public function getStatusToneAttribute(): string
    {
        return self::STATUS_TONES[$this->status] ?? 'badge-gray';
    }

    public function getLabelAttribute(): string
    {
        return $this->title ?: ($this->url ? __('رابط إعلان') : __('إعلان ممول'));
    }

    public function getPeriodLabelAttribute(): string
    {
        if (! $this->period_from && ! $this->period_to) {
            return '—';
        }

        return collect([$this->period_from, $this->period_to])
            ->filter()
            ->map(fn ($date) => $date->format('d/m'))
            ->implode(' — ');
    }

    public function getDurationDaysAttribute(): ?int
    {
        if (! $this->period_from || ! $this->period_to) {
            return null;
        }

        return (int) $this->period_from->diffInDays($this->period_to);
    }
}
