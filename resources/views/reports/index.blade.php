@extends('layouts.app')

@section('title', 'التقارير')
@section('subtitle', 'تقرير شهري لمصاريف كل صفحة')

@section('content')
    <div class="page-head">
        <div>
            <div class="page-title">التقرير الشهري {{ $year }}</div>
            <div class="page-sub">إجمالي المصروف لكل صفحة في كل شهر</div>
        </div>
        <div class="actions">
            <form method="GET" action="{{ route('reports.index') }}" class="filter-bar">
                <div class="field">
                    <label class="label" for="year">السنة</label>
                    <select class="select" id="year" name="year" onchange="this.form.submit()">
                        @foreach (range(now()->year + 1, now()->year - 3) as $option)
                            <option value="{{ $option }}" @selected($option === $year)>{{ $option }}</option>
                        @endforeach
                    </select>
                </div>
            </form>
            <button class="btn btn-ghost" onclick="window.print()"><x-icon name="print" /> طباعة</button>
        </div>
    </div>

    <div class="stats">
        <div class="stat">
            <div class="stat-label">مصروف {{ $year }}</div>
            <div class="stat-value">{{ usd($grandTotal) }}</div>
        </div>
        <div class="stat tone-green">
            <div class="stat-label">المدفوع في {{ $year }}</div>
            <div class="stat-value">{{ usd($totals->paid()) }}</div>
        </div>
        <div class="stat {{ $totals->isSettled() ? 'tone-green' : 'tone-red' }}">
            <div class="stat-label">المتبقي</div>
            <div class="stat-value">{{ usd($totals->remainingUsd()) }}</div>
            <div class="stat-hint">{{ iqd($totals->remainingIqd()) }}</div>
        </div>
        <div class="stat tone-amber">
            <div class="stat-label">متوسط الشهر</div>
            <div class="stat-value">{{ usd($grandTotal / 12) }}</div>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <div>
                <div class="card-title">المصروف حسب الصفحة والشهر</div>
                <div class="card-sub">القيم بالدولار حسب تاريخ بداية الإعلان</div>
            </div>
        </div>
        <div class="card-body tight">
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>الصفحة</th>
                            @foreach ($months as $month)
                                <th class="center">{{ $month }}</th>
                            @endforeach
                            <th>الإجمالي</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rows as $row)
                            <tr>
                                <td>
                                    <span class="badge"
                                          style="background: {{ $row['brand']->color }}1a; color: {{ $row['brand']->color }}">
                                        {{ $row['brand']->name }}
                                    </span>
                                </td>
                                @foreach ($row['months'] as $month => $total)
                                    <td class="center num {{ $total > 0 ? '' : 'muted' }}">
                                        {{ $total > 0 ? num($total, 2) : '—' }}
                                    </td>
                                @endforeach
                                <td class="money">{{ usd($row['total']) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td>الإجمالي</td>
                            @foreach ($monthTotals as $total)
                                <td class="center num">{{ $total > 0 ? num($total, 2) : '—' }}</td>
                            @endforeach
                            <td class="money">{{ usd($grandTotal) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        <div class="card-foot small muted">
            الأرقام تمثل «القيمة النهائية» (المصروف الفعلي) لكل إعلان، مجمّعة حسب شهر بداية الحملة.
        </div>
    </div>
@endsection
