@extends('layouts.app')

@section('title', __('التقارير'))
@section('subtitle', __('تقرير شهري وتقرير لكل صفحة على حدة'))

@section('content')
    <div class="page-head">
        <div>
            <div class="page-title">{{ __('التقرير الشهري :year', ['year' => $year]) }}</div>
            <div class="page-sub">{{ __('إجمالي المصروف لكل صفحة في كل شهر') }}</div>
        </div>
        <div class="actions no-print">
            <button class="btn btn-ghost" onclick="window.print()"><x-icon name="print" /> {{ __('طباعة / PDF') }}</button>
            <a class="btn btn-ghost"
               href="{{ route('export.report', array_filter(['brand' => $filters['brand'], 'from' => $filters['from'], 'to' => $filters['to'], 'year' => $year])) }}">
                <x-icon name="download" /> {{ __('تصدير Excel') }}
            </a>
        </div>
    </div>

    <div class="card no-print">
        <div class="card-body">
            <form method="GET" action="{{ route('reports.index') }}" class="filter-bar">
                <div class="field">
                    <label class="label" for="year">{{ __('السنة') }}</label>
                    <select class="select" id="year" name="year">
                        @foreach (range(now()->year + 1, now()->year - 3) as $option)
                            <option value="{{ $option }}" @selected($option === $year)>{{ $option }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field" style="min-width:220px">
                    <label class="label" for="brand">{{ __('الصفحة') }}</label>
                    <select class="select" id="brand" name="brand">
                        <option value="">{{ __('كل الصفحات') }}</option>
                        @foreach ($brands as $option)
                            <option value="{{ $option->id }}" @selected($filters['brand'] === $option->id)>
                                {{ $option->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label class="label" for="from">{{ __('من تاريخ') }}</label>
                    <input class="input num" type="date" id="from" name="from" value="{{ $filters['from'] }}">
                </div>
                <div class="field">
                    <label class="label" for="to">{{ __('إلى تاريخ') }}</label>
                    <input class="input num" type="date" id="to" name="to" value="{{ $filters['to'] }}">
                </div>
                <button class="btn btn-primary" type="submit"><x-icon name="filter" /> {{ __('تطبيق') }}</button>
                @if (array_filter($filters))
                    <a class="btn btn-ghost" href="{{ route('reports.index', ['year' => $year]) }}">{{ __('إعادة تعيين') }}</a>
                @endif
            </form>
            <div class="help mt-1">{{ __('اختر صفحة معينة لعرض تقرير تفصيلي بإعلاناتها جاهز للطباعة أو الحفظ PDF.') }}</div>
        </div>
    </div>

    <div class="print-head">
        <div class="print-brand">{{ \App\Models\Setting::companyName() }}</div>
        <h1>
            {{ $brand ? __('تقرير الصفحة: :name', ['name' => $brand->name]) : __('التقرير الشهري لكل الصفحات') }}
        </h1>
        <div class="print-meta">
            {{ __('الفترة') }}: <strong>{{ $rangeFrom }}</strong> — <strong>{{ $rangeTo }}</strong>
            · {{ __('تاريخ الطباعة') }}: <strong>{{ now()->format('d/m/Y H:i') }}</strong>
        </div>
    </div>

    <div class="stats">
        <div class="stat">
            <div class="stat-label">{{ __('إجمالي المصروف') }}</div>
            <div class="stat-value">{{ usd($grandTotal) }}</div>
            <div class="stat-hint">{{ lyd($grandTotalLyd) }}</div>
        </div>
        <div class="stat tone-green">
            <div class="stat-label">{{ __('المدفوع') }}</div>
            <div class="stat-value">{{ usd($totals->paid()) }}</div>
            <div class="stat-hint">{{ lyd($totals->paidInLyd()) }}</div>
        </div>
        <div class="stat {{ $totals->isSettled() ? 'tone-green' : 'tone-red' }}">
            <div class="stat-label">{{ __('المتبقي') }}</div>
            <div class="stat-value">{{ usd($totals->remainingUsd()) }}</div>
            <div class="stat-hint">{{ lyd($totals->remainingLyd()) }}</div>
        </div>
        <div class="stat tone-amber">
            <div class="stat-label">{{ __('عدد الإعلانات') }}</div>
            <div class="stat-value">{{ num($rows->sum('entries')) }}</div>
            <div class="stat-hint">{{ $brand ? $brand->name : __('كل الصفحات') }}</div>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <div>
                <div class="card-title">{{ __('المصروف حسب الصفحة والشهر') }}</div>
                <div class="card-sub">{{ __('القيم بالدولار حسب تاريخ بداية الإعلان') }}</div>
            </div>
        </div>
        <div class="card-body tight">
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>{{ __('الصفحة') }}</th>
                            @foreach ($months as $month)
                                <th class="center">{{ $month }}</th>
                            @endforeach
                            <th>{{ __('الإجمالي') }}</th>
                            <th class="col-lyd">{{ __('بالدينار') }}</th>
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
                                <td class="money col-lyd">{{ lyd($row['total_lyd']) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td>{{ __('الإجمالي') }}</td>
                            @foreach ($monthTotals as $total)
                                <td class="center num">{{ $total > 0 ? num($total, 2) : '—' }}</td>
                            @endforeach
                            <td class="money">{{ usd($grandTotal) }}</td>
                            <td class="money col-lyd">{{ lyd($grandTotalLyd) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        <div class="card-foot small muted">
            {{ __('الأرقام تمثل «القيمة النهائية» (المصروف الفعلي) لكل إعلان، مجمّعة حسب شهر بداية الحملة، والدينار محسوب بسعر صرف كل إعلان.') }}
        </div>
    </div>

    @if ($brand)
        <div class="card mt-2 print-keep">
            <div class="card-head">
                <div>
                    <div class="card-title">{{ __('تقرير تفصيلي') }} — {{ $brand->name }}</div>
                    <div class="card-sub">
                        {{ __(':count إعلان في الفترة المحددة', ['count' => num($entries->count())]) }}
                    </div>
                </div>
                <div class="actions no-print">
                    <a class="btn btn-ghost btn-sm"
                       href="{{ route('export.report', ['brand' => $brand->id, 'from' => $rangeFrom, 'to' => $rangeTo]) }}">
                        <x-icon name="download" /> {{ __('تصدير Excel') }}
                    </a>
                    <a class="btn btn-ghost btn-sm"
                       href="{{ route('export.entries', ['brand' => $brand->id, 'from' => $rangeFrom, 'to' => $rangeTo]) }}">
                        <x-icon name="download" /> {{ __('تصدير CSV') }}
                    </a>
                </div>
            </div>
            <div class="card-body tight">
                @if ($entries->isEmpty())
                    <div class="empty">
                        <strong>{{ __('لا إعلانات في هذه الفترة') }}</strong>
                        {{ __('جرّب توسيع الفترة أو اختيار صفحة أخرى.') }}
                    </div>
                @else
                    <div class="table-wrap">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('الفترة') }}</th>
                                    <th>{{ __('الإعلان') }}</th>
                                    <th>{{ __('القيمة') }}</th>
                                    <th>{{ __('القيمة النهائية') }}</th>
                                    <th class="col-rate">{{ __('سعر الصرف') }}</th>
                                    <th class="col-lyd">{{ __('القيمة بالدينار') }}</th>
                                    <th>{{ __('الحالة') }}</th>
                                    <th>{{ __('ملاحظات') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($entries as $entry)
                                    <tr>
                                        <td class="row-num">{{ $loop->iteration }}</td>
                                        <td class="nowrap muted">{{ $entry->period_label }}</td>
                                        <td>
                                            @if ($entry->url)
                                                <a href="{{ $entry->url }}" target="_blank" rel="noopener">{{ $entry->label }}</a>
                                            @else
                                                {{ $entry->label }}
                                            @endif
                                        </td>
                                        <td class="money">{{ usd($entry->budget) }}</td>
                                        <td class="money">{{ usd($entry->spent) }}</td>
                                        <td class="num muted col-rate">{{ rate_label($entry->rate()) }}</td>
                                        <td class="money col-lyd">{{ lyd($entry->spentLyd()) }}</td>
                                        <td><span class="badge {{ $entry->status_tone }}">{{ $entry->status_label }}</span></td>
                                        <td class="muted small">{{ $entry->note }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3">{{ __('إجمالي المعروض') }}</td>
                                    <td class="money">{{ usd($entries->sum('budget')) }}</td>
                                    <td class="money">{{ usd($entries->sum('spent')) }}</td>
                                    <td class="col-rate"></td>
                                    <td class="money col-lyd">{{ lyd($entries->sum(fn ($e) => $e->spentLyd())) }}</td>
                                    <td colspan="2"></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @endif
            </div>
            <div class="card-foot small muted no-print">
                {{ __('عند الطباعة أو التصدير يُخفى سعر الصرف والقيمة بالدينار، وتظهر بقية البيانات.') }}
            </div>
        </div>
    @endif
@endsection
