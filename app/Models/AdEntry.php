<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdEntry extends Model
{
    /** @use HasFactory<\Database\Factories\AdEntryFactory> */
    use HasFactory;

    protected $fillable = [
        'brand_id', 'title', 'url', 'budget', 'spent', 'period_from', 'period_to', 'note',
    ];

    protected function casts(): array
    {
        return [
            'budget' => 'decimal:2',
            'spent' => 'decimal:2',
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

    public function getLabelAttribute(): string
    {
        return $this->title ?: ($this->url ? 'رابط إعلان' : 'إعلان ممول');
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
