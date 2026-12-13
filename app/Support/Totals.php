<?php

namespace App\Support;

use App\Models\Setting;

final readonly class Totals
{
    public function __construct(
        public float $budget = 0.0,
        public float $spent = 0.0,
        public float $budgetLyd = 0.0,
        public float $spentLyd = 0.0,
        public float $paidUsd = 0.0,
        public float $paidLyd = 0.0,
        public int $entries = 0,
        public float $rate = Setting::DEFAULT_RATE,
    ) {}

    public static function empty(float $rate): self
    {
        return new self(rate: $rate);
    }

    /** Total paid, expressed in dollars. */
    public function paid(): float
    {
        return round($this->paidUsd, 2);
    }

    /** Total paid, expressed in Libyan dinars. */
    public function paidInLyd(): float
    {
        return round($this->paidLyd, 2);
    }

    /** Positive means the client still owes money. */
    public function remainingUsd(): float
    {
        return round($this->spent - $this->paidUsd, 2);
    }

    public function remainingLyd(): float
    {
        return round($this->spentLyd - $this->paidLyd, 2);
    }

    public function budgetLeft(): float
    {
        return round($this->budget - $this->spent, 2);
    }

    public function utilization(): float
    {
        if ($this->budget <= 0) {
            return $this->spent > 0 ? 100.0 : 0.0;
        }

        return round($this->spent / $this->budget * 100, 1);
    }

    public function isSettled(): bool
    {
        return $this->remainingUsd() <= 0.01;
    }

    public function plus(self $other): self
    {
        return new self(
            budget: $this->budget + $other->budget,
            spent: $this->spent + $other->spent,
            budgetLyd: $this->budgetLyd + $other->budgetLyd,
            spentLyd: $this->spentLyd + $other->spentLyd,
            paidUsd: $this->paidUsd + $other->paidUsd,
            paidLyd: $this->paidLyd + $other->paidLyd,
            entries: $this->entries + $other->entries,
            rate: $this->rate,
        );
    }
}
