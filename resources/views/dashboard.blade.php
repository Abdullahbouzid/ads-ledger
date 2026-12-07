@extends('layouts.app')

@section('title', 'لوحة المتابعة')
@section('subtitle', 'نظرة شاملة على مصاريف الإعلانات والدفعات والمبالغ المتبقية')

@section('content')
    <div class="page-head">
        <div>
            <div class="page-title">نظرة عامة</div>
            <div class="page-sub">
                {{ $from || $to ? 'الفترة: '.($from ?: 'البداية').' — '.($to ?: 'الآن') : 'كل الفترات' }}
            </div>
        </div>

        <div class="actions">
            <form method="GET" action="{{ route('dashboard') }}" class="filter-bar">
                <div class="field">
                    <label class="label" for="from">من تاريخ</label>
                    <input class="input num" type="date" id="from" name="from" value="{{ $from }}">
                </div>
                <div class="field">
                    <label class="label" for="to">إلى تاريخ</label>
                    <input class="input num" type="date" id="to" name="to" value="{{ $to }}">
                </div>
                <button class="btn btn-ghost" type="submit"><x-icon name="filter" /> تطبيق</button>
                @if ($from || $to)
                    <a class="btn btn-ghost" href="{{ route('dashboard') }}">إلغاء</a>
                @endif
            </form>
            <a class="btn btn-primary" href="{{ route('entries.create') }}"><x-icon name="plus" /> إعلان جديد</a>
        </div>
    </div>

    <div class="stats">
        <div class="stat">
            <div class="stat-icon"><x-icon name="chart" /></div>
            <div class="stat-label">إجمالي المصروف</div>
            <div class="stat-value">{{ usd($totals->spent) }}</div>
            <div class="stat-hint">{{ num($totals->entries) }} إعلان مسجّل</div>
        </div>

        <div class="stat tone-green">
            <div class="stat-icon"><x-icon name="wallet" /></div>
            <div class="stat-label">إجمالي المدفوعات</div>
            <div class="stat-value">{{ usd($totals->paid()) }}</div>
            <div class="stat-hint">سعر الصرف 1$ = {{ num($totals->rate) }} د.ع</div>
        </div>

        <div class="stat {{ $totals->isSettled() ? 'tone-green' : 'tone-red' }}">
            <div class="stat-icon"><x-icon name="coins" /></div>
            <div class="stat-label">المبلغ المتبقي</div>
            <div class="stat-value">{{ usd($totals->remainingUsd()) }}</div>
            <div class="stat-hint">{{ iqd($totals->remainingIqd()) }}</div>
        </div>

        <div class="stat tone-amber">
            <div class="stat-icon"><x-icon name="layers" /></div>
            <div class="stat-label">الميزانية المخصصة</div>
            <div class="stat-value">{{ usd($totals->budget) }}</div>
            <div class="bar mt-1">
                <div class="bar-fill {{ $totals->utilization() > 100 ? 'red' : '' }}"
                     style="width: {{ min(100, $totals->utilization()) }}%"></div>
            </div>
            <div class="stat-hint">تم استهلاك {{ num($totals->utilization(), 1) }}%</div>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <div>
                <div class="card-title">لوحة الصفحات</div>
                <div class="card-sub">مصاريف كل صفحة كما في كشف الإعلانات</div>
            </div>
            <div class="actions">
                <a class="btn btn-ghost btn-sm" href="{{ route('export.entries', ['from' => $from, 'to' => $to]) }}">
                    <x-icon name="download" /> تصدير CSV
                </a>
                <button class="btn btn-ghost btn-sm" onclick="window.print()">
                    <x-icon name="print" /> طباعة
                </button>
            </div>
        </div>
        <div class="card-body">
            @if ($brands->isEmpty())
                <div class="empty">
                    <strong>لا توجد صفحات بعد</strong>
                    أضف صفحة أولاً من قسم الصفحات ثم ابدأ بتسجيل الإعلانات.
                </div>
            @else
                <div class="board">
                    @foreach ($brands as $brand)
                        @php($t = $byBrand->get($brand->id) ?? \App\Support\Totals::empty($totals->rate))
                        <div class="board-col">
                            <div class="board-head" style="background: {{ $brand->color }}">
                                <div class="name">{{ $brand->name }}</div>
                                <div class="sum">{{ num($t->entries) }} إعلان · {{ usd($t->spent) }}</div>
                                <a class="open" href="{{ route('brands.show', $brand) }}">فتح</a>
                            </div>

                            <div class="board-body">
                                @forelse ($brand->entries as $entry)
                                    <div class="board-row">
                                        <div class="what" title="{{ $entry->label }}">{{ $entry->label }}</div>
                                        <div class="val">{{ usd($entry->spent) }}</div>
                                        <div class="when">{{ $entry->period_label }}</div>
                                        <div class="val"><small>{{ usd($entry->budget) }}</small></div>
                                    </div>
                                @empty
                                    <div class="empty small">لا إعلانات في هذه الفترة</div>
                                @endforelse
                            </div>

                            <div class="board-foot">
                                <div class="line"><span>الميزانية</span><strong>{{ usd($t->budget) }}</strong></div>
                                <div class="line"><span>المدفوع</span><strong>{{ usd($t->paid()) }}</strong></div>
                                <div class="line total">
                                    <span>المتبقي</span>
                                    <strong class="{{ $t->remainingUsd() > 0 ? 'negative' : 'positive' }}">
                                        {{ usd($t->remainingUsd()) }}
                                    </strong>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div class="split mt-2">
        <div class="card">
            <div class="card-head">
                <div>
                    <div class="card-title">المصروف الشهري</div>
                    <div class="card-sub">آخر 6 أشهر حسب تاريخ بداية الإعلان</div>
                </div>
            </div>
            <div class="card-body">
                @php($max = max(array_column($chart, 'total')) ?: 1)
                <div class="chart">
                    @foreach ($chart as $point)
                        <div class="chart-col">
                            <div class="chart-bar" style="height: {{ max(4, round($point['total'] / $max * 100)) }}%">
                                <span>{{ num($point['total']) }}$</span>
                            </div>
                            <div class="chart-label">{{ $point['short'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-head">
                <div class="card-title">ملخص الصفحات</div>
            </div>
            <div class="card-body tight">
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>الصفحة</th>
                                <th>المصروف</th>
                                <th>المدفوع</th>
                                <th>المتبقي</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($brands as $brand)
                                @php($t = $byBrand->get($brand->id) ?? \App\Support\Totals::empty($totals->rate))
                                <tr>
                                    <td>
                                        <span class="badge" style="background: {{ $brand->color }}1a; color: {{ $brand->color }}">
                                            {{ $brand->name }}
                                        </span>
                                    </td>
                                    <td class="money">{{ usd($t->spent) }}</td>
                                    <td class="money">{{ usd($t->paid()) }}</td>
                                    <td class="money {{ $t->remainingUsd() > 0 ? 'negative' : 'positive' }}">
                                        {{ usd($t->remainingUsd()) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td>الإجمالي</td>
                                <td class="money">{{ usd($totals->spent) }}</td>
                                <td class="money">{{ usd($totals->paid()) }}</td>
                                <td class="money">{{ usd($totals->remainingUsd()) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="card-foot small muted">
                المتبقي بالدينار: <strong class="ltr">{{ iqd($totals->remainingIqd()) }}</strong>
            </div>
        </div>
    </div>

    <div class="card mt-2">
        <div class="card-head">
            <div>
                <div class="card-title">أحدث الدفعات</div>
                <div class="card-sub">آخر 5 دفعات مستلمة</div>
            </div>
            <div class="actions">
                <a class="btn btn-ghost btn-sm" href="{{ route('payments.index') }}">كل الدفعات</a>
                <a class="btn btn-primary btn-sm" href="{{ route('payments.create') }}"><x-icon name="plus" /> دفعة</a>
            </div>
        </div>
        <div class="card-body tight">
            @if ($recentPayments->isEmpty())
                <div class="empty"><strong>لا دفعات مسجلة</strong> أضف دفعة أولى للعميل لتظهر هنا.</div>
            @else
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>الدفعة</th>
                                <th>الصفحة</th>
                                <th>المبلغ</th>
                                <th>التاريخ</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentPayments as $payment)
                                <tr>
                                    <td><span class="badge badge-blue">{{ $payment->label }}</span></td>
                                    <td>{{ $payment->brand?->name ?? 'الحساب العام' }}</td>
                                    <td class="money">
                                        {{ $payment->currency === 'IQD' ? iqd($payment->amount) : usd($payment->amount) }}
                                    </td>
                                    <td class="muted nowrap">{{ $payment->paid_at?->format('d/m/Y') }}</td>
                                    <td class="actions">
                                        <a class="btn btn-icon" href="{{ route('payments.edit', $payment) }}">
                                            <x-icon name="edit" />
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
