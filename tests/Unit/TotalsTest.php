<?php

namespace Tests\Unit;

use App\Support\Totals;
use PHPUnit\Framework\TestCase;

class TotalsTest extends TestCase
{
    public function test_it_calculates_the_remaining_balance_in_dollars_and_dinars(): void
    {
        $totals = new Totals(
            budget: 900,
            spent: 771.59,
            spentLyd: 771.59 * 4.85,
            paidUsd: 500,
            paidLyd: 500 * 4.85,
            entries: 17,
            rate: 4.85,
        );

        $this->assertSame(771.59, $totals->spent);
        $this->assertSame(500.0, $totals->paid());
        $this->assertSame(271.59, $totals->remainingUsd());
        $this->assertSame(1317.21, round($totals->remainingLyd(), 2));
        $this->assertFalse($totals->isSettled());
    }

    public function test_dinar_payments_are_converted_to_dollars(): void
    {
        $totals = new Totals(spent: 100, spentLyd: 485, paidLyd: 485, paidUsd: 100, rate: 4.85);

        $this->assertSame(100.0, $totals->paid());
        $this->assertSame(0.0, $totals->remainingUsd());
        $this->assertSame(0.0, $totals->remainingLyd());
        $this->assertTrue($totals->isSettled());
    }

    public function test_overpayment_results_in_a_negative_remaining_balance(): void
    {
        $totals = new Totals(
            budget: 400,
            spent: 350,
            spentLyd: 350 * 4.85,
            paidUsd: 640,
            paidLyd: 640 * 4.85,
            rate: 4.85,
        );

        $this->assertSame(-290.0, $totals->remainingUsd());
        $this->assertSame(-1406.5, $totals->remainingLyd());
        $this->assertTrue($totals->isSettled());
        $this->assertSame(50.0, $totals->budgetLeft());
    }

    public function test_utilization_never_divides_by_zero(): void
    {
        $this->assertSame(0.0, (new Totals)->utilization());
        $this->assertSame(50.0, (new Totals(budget: 100, spent: 50))->utilization());
    }

    public function test_totals_can_be_summed(): void
    {
        $sum = (new Totals(budget: 100, spent: 40, spentLyd: 194, paidUsd: 10, paidLyd: 48.5, entries: 2))
            ->plus(new Totals(budget: 50, spent: 60, spentLyd: 291, paidUsd: 1, paidLyd: 4.85, entries: 1));

        $this->assertSame(150.0, $sum->budget);
        $this->assertSame(100.0, $sum->spent);
        $this->assertSame(11.0, $sum->paid());
        $this->assertSame(485.0, $sum->spentLyd);
        $this->assertSame(53.35, $sum->paidInLyd());
        $this->assertSame(3, $sum->entries);
    }
}
