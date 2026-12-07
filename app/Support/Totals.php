<?php

namespace App\Support;

final readonly class Totals
{
    public function __construct(
        public float $budget = 0.0,
        public float $spent = 0.0,
        public float $paidUsd = 0.0,
        public float $paidIqd = 0.0,
        public int $entries = 0,
        public int $rate = 1320,
    ) {}

    public static function empty(int $rate): self
    {
        return new self(rate: $rate);
    }

    /** Total paid converted to USD. */
    public function paid(): float
    {
        return round($this->paidUsd + ($this->paidIqd / max($this->rate, 1)), 2);
    }

    /** Positive means the client still owes money. */
    public function remainingUsd(): float
    {
        return round($this->spent - $this->paid(), 2);
    }

    public function remainingIqd(): float
    {
        return round($this->remainingUsd() * $this->rate, 2);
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
            paidUsd: $this->paidUsd + $other->paidUsd,
            paidIqd: $this->paidIqd + $other->paidIqd,
            entries: $this->entries + $other->entries,
            rate: $this->rate,
        );
    }
}
