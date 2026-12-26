<?php

namespace Database\Seeders;

use App\Models\AdEntry;
use App\Models\Brand;
use App\Models\Payment;
use App\Models\Setting;
use App\Models\Treasury;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * Seeds the pages, ad rows and payments transcribed from the client's
 * spreadsheet screenshots (sheets: فلافل القدس، فرع الزين، KIKO، TUNA، عطور الوادي).
 *
 * Row format: [budget, spent, date A, date B, title, url, note]
 * The two dates are given as written in the sheet (dd/mm) and are normalised
 * into a start/end range by the smallest positive span.
 */
class LedgerSeeder extends Seeder
{
    private int $year = 2025;

    private float $rate = Setting::DEFAULT_RATE;

    public function run(): void
    {
        if (Brand::query()->exists()) {
            return;
        }

        $this->rate = Setting::exchangeRate();

        $this->seedTreasuries();

        $order = 0;

        foreach ($this->pages() as $name => $page) {
            $brand = Brand::create([
                'name' => $name,
                'color' => $page['color'],
                'sort_order' => ++$order,
            ]);

            foreach ($page['rows'] as $row) {
                [$budget, $spent, $a, $b, $title, $url, $note] = $row + [null, null, null, null, null, null, null];
                [$from, $to] = $this->period($a, $b, $row[7] ?? $this->year);

                $brand->entries()->create([
                    'title' => $title,
                    'url' => $url ? 'https://'.ltrim($url, '/') : null,
                    'budget' => $budget,
                    'spent' => $spent,
                    'exchange_rate' => $this->rate,
                    'status' => match (true) {
                        (float) $spent <= 0 => AdEntry::STATUS_PAUSED,
                        (float) $spent >= (float) $budget => AdEntry::STATUS_COMPLETED,
                        default => AdEntry::STATUS_ACTIVE,
                    },
                    'period_from' => $from,
                    'period_to' => $to,
                    'note' => $note,
                ]);
            }
        }

        $this->seedPayments();
        $this->seedTreasuryTransactions();
    }

    private function seedTreasuries(): void
    {
        Treasury::create([
            'name' => 'خزينة المصرف',
            'type' => 'bank',
            'currency' => 'USD',
            'opening_balance' => 0,
            'sort_order' => 1,
            'notes' => 'بطاقة ماستر كارد بالدولار: تُخصم منها مصاريف الإعلانات.',
        ]);

        Treasury::create([
            'name' => 'خزينة الكاش',
            'type' => 'cash',
            'currency' => 'LYD',
            'opening_balance' => 0,
            'sort_order' => 2,
            'notes' => 'النقد بالدينار الليبي: تُشحن بقيمة الدفعات.',
        ]);
    }

    private function seedPayments(): void
    {
        $bank = Treasury::query()->where('type', 'bank')->first();
        $cash = Treasury::query()->where('type', 'cash')->first();

        $tuna = Brand::query()->where('name', 'TUNA SANDWICH')->first();
        $falafel = Brand::query()->where('name', 'فلافل القدس')->first();

        if ($falafel) {
            Payment::create([
                'brand_id' => $falafel->id,
                'treasury_id' => $bank?->id,
                'settlement_treasury_id' => $cash?->id,
                'label' => 'دفعة أولى',
                'amount' => 500,
                'currency' => 'USD',
                'exchange_rate' => $this->rate,
                'paid_at' => Carbon::create(2026, 9, 1),
                'note' => 'دفعة مستلمة من العميل تغطي صفحات فلافل القدس وفرع الزين.',
            ]);
        }

        if ($tuna) {
            Payment::create([
                'brand_id' => $tuna->id,
                'treasury_id' => $bank?->id,
                'settlement_treasury_id' => $cash?->id,
                'label' => 'دفعة أولى',
                'amount' => 640,
                'currency' => 'USD',
                'exchange_rate' => $this->rate,
                'paid_at' => Carbon::create($this->year, 1, 15),
                'note' => 'دفعة أولى لصفحة تونة ساندويتش.',
            ]);
        }
    }

    private function seedTreasuryTransactions(): void
    {
        $bank = Treasury::query()->where('type', 'bank')->first();
        $cash = Treasury::query()->where('type', 'cash')->first();

        $month = Carbon::now()->startOfMonth();

        $rows = [
            [$bank, 'deposit', 2000, 'USD', Carbon::create(2026, 9, 5), 'شحن بطاقة ماستر كارد لبدء الحملات.'],
            [$bank, 'deposit', 400, 'USD', $month->copy()->addDays(2), 'شحن رصيد البطاقة لشهر جديد.'],
            [$bank, 'withdraw', 150, 'USD', $month->copy()->addDays(9), 'خصم مصروف حملات الشهر من البطاقة.'],
            [$cash, 'deposit', 500, 'LYD', Carbon::create($this->year, 1, 10), 'شحن الخزينة النقدية.'],
        ];

        foreach ($rows as [$treasury, $type, $amount, $currency, $date, $note]) {
            if (! $treasury) {
                continue;
            }

            $treasury->transactions()->create([
                'type' => $type,
                'amount' => $amount,
                'currency' => $currency,
                'exchange_rate' => $this->rate,
                'occurred_at' => $date,
                'note' => $note,
            ]);
        }
    }

    /**
     * @return array{0: Carbon, 1: Carbon}
     */
    private function period(string $a, string $b, int $year): array
    {
        [$dayA, $monthA] = array_map('intval', explode('/', $a));
        [$dayB, $monthB] = array_map('intval', explode('/', $b));

        $x = Carbon::create($year, $monthA, $dayA)->startOfDay();
        $y = Carbon::create($year, $monthB, $dayB)->startOfDay();

        $best = null;

        foreach ([[$x, $y], [$y, $x], [$y->copy()->subYear(), $x], [$x->copy()->subYear(), $y]] as [$start, $end]) {
            $span = $start->diffInDays($end, false);

            if ($span >= 0 && ($best === null || $span < $best[2])) {
                $best = [$start, $end, $span];
            }
        }

        return [$best[0], $best[1]];
    }

    /**
     * @return array<string, array{color: string, rows: array<int, array<int, mixed>>}>
     */
    private function pages(): array
    {
        return [
            'فلافل القدس' => [
                'color' => '#F39200',
                'rows' => [
                    [50, 50, '19/06', '14/06', null, 'facebook.com/share/v1r10ndm6'],
                    [100, 100, '25/06', '18/06', null, 'facebook.com/share/v1r10ndm6'],
                    [25, 25, '06/07', '02/07', null, 'facebook.com/share/v1r10ndm6'],
                    [25, 25, '06/07', '02/07', null, 'facebook.com/share/v1r10ndm6'],
                    [25, 25, '08/07', '07/07', null, 'facebook.com/share/v1r10ndm6'],
                    [25, 25, '11/07', '08/07', null, 'facebook.com/share/v1r10ndm6'],
                    [25, 25, '14/07', '10/07', null, 'facebook.com/share/v1r10ndm6'],
                    [25, 25, '16/07', '12/07', null, 'facebook.com/share/v1r10ndm6'],
                    [25, 50, '28/07', '23/07', 'المنشور مثبت على الصفحة', null, 'المنشور مثبت على الصفحة لمدة 30 يوم'],
                    [100, 100, '02/08', '29/07', null, 'facebook.com/share/v1r10ndm6'],
                    [25, 48, '03/08', '30/07', null, 'facebook.com/share/v1r10ndm6'],
                    [100, 100, '07/08', '02/08', null, 'facebook.com/share/v1r10ndm6'],
                    [50, 50, '18/08', '13/08', null, 'facebook.com/share/v1r10ndm6'],
                    [25, 25, '19/08', '14/08', null, 'facebook.com/share/v1r10ndm6'],
                    [25, 25, '22/08', '18/08', null, 'facebook.com/share/v1r10ndm6'],
                    [25, 25, '27/08', '24/08', null, 'facebook.com/share/v1r10ndm6'],
                    [25, 25, '29/08', '25/08', null, 'facebook.com/share/v1r10ndm6'],
                    [25, 25, '02/09', '29/08', null, 'facebook.com/share/v1r10ndm6'],
                    [25, 25, '03/09', '31/08', null, 'facebook.com/share/v1r10ndm6'],
                    [25, 25, '11/09', '07/09', null, 'facebook.com/share/v1r10ndm6'],
                    [50, 50, '13/09', '08/09', null, 'facebook.com/share/v1r10ndm6'],
                    [100, 100, '17/09', '11/09', null, 'facebook.com/share/v1r10ndm6'],
                    [25, 25, '17/09', '13/09', null, 'facebook.com/share/v1r10ndm6'],
                    [50, 50, '20/09', '15/09', null, 'facebook.com/share/v1r10ndm6'],
                    [50, 50, '24/09', '19/09', null, 'facebook.com/share/v1r10ndm6'],
                    [50, 50, '28/09', '23/09', null, 'facebook.com/share/v1r10ndm6'],
                    [50, 50, '28/09', '23/09', null, 'facebook.com/share/v1r10ndm6'],
                    [50, 50, '30/09', '25/09', null, 'facebook.com/share/v1r10ndm6'],
                    [25, 25, '06/10', '02/10', null, 'facebook.com/share/v1r10ndm6'],
                    [25, 25, '07/10', '02/10', null, 'facebook.com/share/v1r10ndm6'],
                    [50, 50, '11/10', '05/10', null, 'facebook.com/share/v1r10ndm6'],
                    [25, 25, '12/10', '07/10', null, 'facebook.com/share/v1r10ndm6'],
                    [50, 50, '19/10', '14/10', null, 'facebook.com/share/v1r10ndm6'],
                    [25, 25, '19/10', '14/10', null, 'facebook.com/share/v1r10ndm6'],
                    [50, 50, '25/10', '20/10', null, 'facebook.com/share/v1r10ndm6'],
                    [50, 50, '25/10', '20/10', null, 'facebook.com/share/v1r10ndm6'],
                    [50, 50, '26/10', '21/10', null, 'facebook.com/share/v1r10ndm6'],
                    // صفوف الصورة الثانية (شهر 8 وما بعده)
                    [50, 49.95, '11/08', '21/08', 'اعلان ممول للصفحة', null, null, 2026],
                    [20, 19.83, '02/09', '06/09', null, 'facebook.com/reel/234203', null, 2026],
                    [50, 44.89, '02/09', '08/09', 'اعلان ممول للصفحة', null, null, 2026],
                    [100, 99.86, '05/09', '12/09', null, 'facebook.com/ZbFuTfeLuy8Z9S54uW', null, 2026],
                    [50, 49.95, '09/09', '14/09', null, 'facebook.com/reel/161411', null, 2026],
                    [100, 99.96, '26/09', '06/10', 'اعلان ممول للصفحة', null, null, 2026],
                    [50, 2.55, '06/10', '11/10', null, 'facebook.com/2fHo15WfSJKQnsNBYxK', null, 2026],
                    [50, 49.90, '12/10', '17/10', null, 'facebook.com/reel/179792', null, 2026],
                    [50, 49.87, '12/10', '17/10', null, 'facebook.com/reel/258247', null, 2026],
                ],
            ],
            'فرع الزين' => [
                'color' => '#D81E05',
                'rows' => [
                    [50, 50, '25/06', '18/06', null, 'facebook.com/share/v1vz7b2k'],
                    [35, 35, '27/06', '23/06', null, 'facebook.com/share/v1vz7b2k'],
                    [25, 25, '28/06', '24/06', null, 'facebook.com/share/v1vz7b2k'],
                    [100, 100, '04/07', '01/07', null, 'facebook.com/share/v1vz7b2k'],
                    [50, 50, '07/07', '04/07', null, 'facebook.com/share/v1vz7b2k'],
                    [50, 50, '11/07', '08/07', null, 'facebook.com/share/v1vz7b2k'],
                    [20, 20, '26/07', '22/07', null, 'facebook.com/share/v1vz7b2k'],
                    [50, 50, '01/08', '27/07', null, 'facebook.com/share/v1vz7b2k'],
                    [45, 45, '02/08', '30/07', null, 'facebook.com/share/v1vz7b2k'],
                    [150, 150, '13/08', '10/08', null, 'facebook.com/share/v1vz7b2k'],
                    [25, 25, '20/08', '17/08', null, 'facebook.com/share/v1vz7b2k'],
                    [25, 25, '20/08', '17/08', null, 'facebook.com/share/v1vz7b2k'],
                    [50, 50, '21/08', '18/08', null, 'facebook.com/share/v1vz7b2k'],
                    [200, 200, '24/08', '20/08', null, 'facebook.com/share/v1vz7b2k'],
                    [25, 25, '26/08', '21/08', null, 'facebook.com/share/v1vz7b2k'],
                    [25, 25, '27/08', '24/08', null, 'facebook.com/share/v1vz7b2k'],
                    [25, 25, '29/08', '25/08', null, 'facebook.com/share/v1vz7b2k'],
                    [200, 200, '01/09', '27/08', null, 'facebook.com/share/v1vz7b2k'],
                    [25, 25, '04/09', '01/09', null, 'facebook.com/share/v1vz7b2k'],
                    [25, 25, '11/09', '07/09', null, 'facebook.com/share/v1vz7b2k'],
                    [25, 25, '12/09', '08/09', null, 'facebook.com/share/v1vz7b2k'],
                    [100, 100, '17/09', '11/09', null, 'facebook.com/share/v1vz7b2k'],
                    [25, 25, '18/09', '13/09', null, 'facebook.com/share/v1vz7b2k'],
                    [50, 50, '20/09', '15/09', null, 'facebook.com/share/v1vz7b2k'],
                    [50, 50, '24/09', '19/09', null, 'facebook.com/share/v1vz7b2k'],
                    [50, 50, '28/09', '23/09', null, 'facebook.com/share/v1vz7b2k'],
                    [50, 50, '28/09', '23/09', null, 'facebook.com/share/v1vz7b2k'],
                    [25, 25, '28/09', '24/09', null, 'facebook.com/share/v1vz7b2k'],
                    [25, 25, '01/10', '27/09', null, 'facebook.com/share/v1vz7b2k'],
                    [50, 50, '07/10', '02/10', null, 'facebook.com/share/v1vz7b2k'],
                    [50, 50, '07/10', '02/10', null, 'facebook.com/share/v1vz7b2k'],
                    [50, 50, '10/10', '05/10', null, 'facebook.com/share/v1vz7b2k'],
                    [50, 50, '19/10', '14/10', null, 'facebook.com/share/v1vz7b2k'],
                    [50, 50, '19/10', '14/10', null, 'facebook.com/share/v1vz7b2k'],
                    [50, 50, '25/10', '20/10', null, 'facebook.com/share/v1vz7b2k'],
                    [50, 50, '25/10', '20/10', null, 'facebook.com/share/v1vz7b2k'],
                    // صفوف الصورة الثانية
                    [30, 29.99, '10/08', '13/08', null, 'facebook.com/reel/277995', null, 2026],
                    [50, 49.93, '11/08', '21/08', 'اعلان ممول للصفحة', null, null, 2026],
                    [50, 49.93, '11/08', '16/08', null, 'facebook.com/7ZDdLhkvdGaRnDQ5urq', null, 2026],
                    [30, 29.96, '15/08', '18/08', null, 'facebook.com/reel/102866', null, 2026],
                    [50, 44.97, '02/09', '08/09', 'اعلان ممول للصفحة', null, null, 2026],
                    [100, 99.94, '26/09', '06/10', 'اعلان ممول للصفحة', null, null, 2026],
                    [50, 49.99, '29/09', '04/10', null, 'facebook.com/reel/197059', null, 2026],
                    [50, 49.89, '01/10', '06/10', null, 'facebook.com/reel/178756', null, 2026],
                ],
            ],
            'KIKO MILANO' => [
                'color' => '#E8008B',
                'rows' => [
                    [100, 100, '15/11', '10/11', null, 'facebook.com/share/v1kiko', null],
                    [81.75, 81.75, '21/11', '11/11', 'إعلان مجمل للصفحة', null, null],
                    [50, 50, '29/11', '22/11', null, 'facebook.com/share/v1kiko', null],
                    [100, 100, '21/12', '16/12', null, 'facebook.com/share/v1kiko', null],
                ],
            ],
            'TUNA SANDWICH' => [
                'color' => '#3F6CA6',
                'rows' => [
                    [100, 100, '05/01', '18/12', null, 'facebook.com/share/v1tuna', null],
                    [100, 100, '21/12', '17/12', null, 'facebook.com/share/v1tuna', null],
                    [50, 50, '29/12', '20/12', null, 'facebook.com/share/v1tuna', null],
                    [25, 25, '29/12', '24/12', null, 'facebook.com/share/v1tuna', null],
                    [25, 25, '29/12', '24/12', null, 'facebook.com/share/v1tuna', null],
                    [50, 50, '09/01', '04/01', null, 'facebook.com/share/v1tuna', null],
                ],
            ],
            'عطور الوادي' => [
                'color' => '#14555A',
                'rows' => [
                    [60, 60, '12/10', '17/10', null, 'facebook.com/share/p/1YrsAkY', null, 2026],
                    [50, 50, '12/10', '17/10', null, 'facebook.com/share/p/1BTReIJt', null, 2026],
                    [50, 49.99, '12/10', '17/10', null, 'facebook.com/share/p/1CWqMfD', null, 2026],
                    [50, 0, '17/10', '27/10', null, 'facebook.com/1188373739819384', null, 2026],
                    [100, 0, '18/10', '28/10', 'اعلان ممول للصفحة', null, null, 2026],
                    [30, 0, '21/10', '25/10', null, 'facebook.com/122596136939395', null, 2026],
                ],
            ],
        ];
    }
}
