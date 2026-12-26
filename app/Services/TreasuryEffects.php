<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Treasury;
use App\Models\TreasuryTransaction;

/**
 * Turns a recorded payment into the two cash movements the office actually does:
 * the dollar amount is charged on the card treasury, the dinar value is
 * deposited into the cash treasury.
 */
class TreasuryEffects
{
    public function cardTreasury(Payment $payment): ?Treasury
    {
        return $payment->treasury
            ?? Treasury::query()->ordered()->inCurrency('USD')->first()
            ?? Treasury::query()->ordered()->where('type', 'bank')->first();
    }

    public function settlementTreasury(Payment $payment): ?Treasury
    {
        return $payment->settlementTreasury
            ?? Treasury::query()->ordered()->inCurrency('LYD')->first()
            ?? Treasury::query()->ordered()->where('type', 'cash')->first();
    }

    public function sync(Payment $payment): void
    {
        $this->clear($payment);

        $rate = $payment->rate();
        $date = $payment->paid_at ?? now();
        $note = $payment->brand?->name
            ? __('دفعة :brand — :label', ['brand' => $payment->brand->name, 'label' => $payment->label])
            : __('دفعة الحساب العام — :label', ['label' => $payment->label]);

        $card = $this->cardTreasury($payment);

        if ($card) {
            $card->transactions()->create([
                'payment_id' => $payment->id,
                'type' => TreasuryTransaction::WITHDRAW,
                'source' => TreasuryTransaction::SOURCE_PAYMENT,
                'amount' => $card->isUsd() ? $payment->usdAmount($rate) : $payment->lydAmount($rate),
                'currency' => $card->currency,
                'exchange_rate' => $rate,
                'occurred_at' => $date,
                'note' => $note,
            ]);
        }

        $cash = $this->settlementTreasury($payment);

        if ($cash) {
            $cash->transactions()->create([
                'payment_id' => $payment->id,
                'type' => TreasuryTransaction::DEPOSIT,
                'source' => TreasuryTransaction::SOURCE_PAYMENT,
                'amount' => $cash->isUsd() ? $payment->usdAmount($rate) : $payment->lydAmount($rate),
                'currency' => $cash->currency,
                'exchange_rate' => $rate,
                'occurred_at' => $date,
                'note' => $note,
            ]);
        }
    }

    public function clear(Payment $payment): void
    {
        $payment->treasuryTransactions()->delete();
    }
}
