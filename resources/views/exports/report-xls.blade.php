<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <style>
        table { border-collapse: collapse; font-family: Tahoma, Arial, sans-serif; font-size: 11pt; }
        th, td { border: 1px solid #999; padding: 5px 8px; text-align: center; }
        th { background: #eef2f8; font-weight: bold; }
        td.text { text-align: right; }
        .title { font-size: 15pt; font-weight: bold; }
        .meta { font-size: 10pt; color: #555; }
        .total { background: #f5f5f5; font-weight: bold; }
    </style>
</head>
<body>
    <p class="title">{{ \App\Models\Setting::companyName() }}</p>
    <p class="title">
        {{ $brand ? __('تقرير الصفحة: :name', ['name' => $brand->name]) : __('التقرير الشهري لكل الصفحات') }}
    </p>
    <p class="meta">
        {{ __('الفترة') }}: {{ $rangeFrom }} — {{ $rangeTo }} ·
        {{ __('تاريخ التصدير') }}: {{ now()->format('d/m/Y H:i') }}
    </p>

    <table>
        <tr>
            <th>{{ __('إجمالي المصروف') }}</th>
            <th>{{ __('المدفوع') }}</th>
            <th>{{ __('المتبقي') }}</th>
            <th>{{ __('عدد الإعلانات') }}</th>
        </tr>
        <tr>
            <td>{{ number_format($grandTotal, 2, '.', '') }}</td>
            <td>{{ number_format($totals->paid(), 2, '.', '') }}</td>
            <td>{{ number_format($totals->remainingUsd(), 2, '.', '') }}</td>
            <td>{{ $rows->sum('entries') }}</td>
        </tr>
    </table>

    <p></p>

    <table>
        <tr>
            <th>{{ __('الصفحة') }}</th>
            @foreach ($months as $month)
                <th>{{ $month }}</th>
            @endforeach
            <th>{{ __('الإجمالي') }}</th>
        </tr>
        @foreach ($rows as $row)
            <tr>
                <td class="text">{{ $row['brand']->name }}</td>
                @foreach ($row['months'] as $total)
                    <td>{{ $total > 0 ? number_format($total, 2, '.', '') : '' }}</td>
                @endforeach
                <td class="total">{{ number_format($row['total'], 2, '.', '') }}</td>
            </tr>
        @endforeach
        <tr>
            <td class="total text">{{ __('الإجمالي') }}</td>
            @foreach ($monthTotals as $total)
                <td class="total">{{ $total > 0 ? number_format($total, 2, '.', '') : '' }}</td>
            @endforeach
            <td class="total">{{ number_format($grandTotal, 2, '.', '') }}</td>
        </tr>
    </table>

    @if ($brand && $entries->isNotEmpty())
        <p></p>

        <table>
            <tr>
                <th>#</th>
                <th>{{ __('الفترة') }}</th>
                <th>{{ __('الإعلان') }}</th>
                <th>{{ __('القيمة') }}</th>
                <th>{{ __('القيمة النهائية') }}</th>
                <th>{{ __('الحالة') }}</th>
                <th>{{ __('ملاحظات') }}</th>
            </tr>
            @foreach ($entries as $entry)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $entry->period_label }}</td>
                    <td class="text">{{ $entry->label }}</td>
                    <td>{{ number_format((float) $entry->budget, 2, '.', '') }}</td>
                    <td>{{ number_format((float) $entry->spent, 2, '.', '') }}</td>
                    <td>{{ $entry->status_label }}</td>
                    <td class="text">{{ $entry->note }}</td>
                </tr>
            @endforeach
            <tr>
                <td class="total" colspan="3">{{ __('إجمالي المعروض') }}</td>
                <td class="total">{{ number_format((float) $entries->sum('budget'), 2, '.', '') }}</td>
                <td class="total">{{ number_format((float) $entries->sum('spent'), 2, '.', '') }}</td>
                <td class="total" colspan="2"></td>
            </tr>
        </table>
    @endif
</body>
</html>
