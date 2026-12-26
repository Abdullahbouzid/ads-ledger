@extends('layouts.app')

@section('title', __('لوحة المتابعة'))
@section('subtitle', __('نظرة شاملة على مصاريف الإعلانات والدفعات والمبالغ المتبقية'))

@section('content')
    <div class="page-head">
        <div>
            <div class="page-title">{{ __('نظرة عامة') }}</div>
            <div class="page-sub">
                {{ $from || $to
                    ? __('الفترة: :from — :to', ['from' => $from ?: __('البداية'), 'to' => $to ?: __('الآن')])
                    : __('كل الفترات') }}
            </div>
        </div>

        <div class="actions">
            <form method="GET" action="{{ route('dashboard') }}" class="filter-bar">
                <div class="field">
                    <label class="label" for="from">{{ __('من تاريخ') }}</label>
                    <input class="input num" type="date" id="from" name="from" value="{{ $from }}">
                </div>
                <div class="field">
                    <label class="label" for="to">{{ __('إلى تاريخ') }}</label>
                    <input class="input num" type="date" id="to" name="to" value="{{ $to }}">
                </div>
                <button class="btn btn-ghost" type="submit"><x-icon name="filter" /> {{ __('تطبيق') }}</button>
                @if ($from || $to)
                    <a class="btn btn-ghost" href="{{ route('dashboard') }}">{{ __('إلغاء') }}</a>
                @endif
            </form>
            <a class="btn btn-primary" href="{{ route('entries.create') }}"><x-icon name="plus" /> {{ __('إعلان جديد') }}</a>
        </div>
    </div>

    <div class="stats">
        <div class="stat">
            <div class="stat-icon"><x-icon name="chart" /></div>
            <div class="stat-label">{{ __('إجمالي المصروف') }}</div>
            <div class="stat-value">{{ usd($totals->spent) }}</div>
            <div class="stat-hint">{{ lyd($totals->spentLyd) }} · {{ __(':count إعلان مسجّل', ['count' => num($totals->entries)]) }}</div>
        </div>

        <div class="stat tone-green">
            <div class="stat-icon"><x-icon name="wallet" /></div>
            <div class="stat-label">{{ __('إجمالي المدفوعات') }}</div>
            <div class="stat-value">{{ usd($totals->paid()) }}</div>
            <div class="stat-hint">{{ lyd($totals->paidInLyd()) }} · {{ __('سعر الصرف :rate', ['rate' => rate_label($totals->rate)]) }}</div>
        </div>

        <div class="stat {{ $totals->isSettled() ? 'tone-green' : 'tone-red' }}">
            <div class="stat-icon"><x-icon name="coins" /></div>
            <div class="stat-label">{{ __('المبلغ المتبقي') }}</div>
            <div class="stat-value">{{ usd($totals->remainingUsd()) }}</div>
            <div class="stat-hint">{{ lyd($totals->remainingLyd()) }}</div>
        </div>

        <div class="stat tone-amber">
            <div class="stat-icon"><x-icon name="layers" /></div>
            <div class="stat-label">{{ __('الميزانية المخصصة') }}</div>
            <div class="stat-value">{{ usd($totals->budget) }}</div>
            <div class="bar mt-1">
                <div class="bar-fill {{ $totals->utilization() > 100 ? 'red' : '' }}"
                     style="width: {{ min(100, $totals->utilization()) }}%"></div>
            </div>
            <div class="stat-hint">{{ __('تم استهلاك :value%', ['value' => num($totals->utilization(), 1)]) }}</div>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <div>
                <div class="card-title">{{ __('لوحة الصفحات') }}</div>
                <div class="card-sub">{{ __('مصاريف كل صفحة كما في كشف الإعلانات') }}</div>
            </div>
            <div class="actions">
                <a class="btn btn-ghost btn-sm" href="{{ route('export.entries', ['from' => $from, 'to' => $to]) }}">
                    <x-icon name="download" /> {{ __('تصدير CSV') }}
                </a>
                <button class="btn btn-ghost btn-sm" onclick="window.print()">
                    <x-icon name="print" /> {{ __('طباعة') }}
                </button>
            </div>
        </div>
        <div class="card-body">
            @if ($brands->isEmpty())
                <div class="empty">
                    <strong>{{ __('لا توجد صفحات بعد') }}</strong>
                    {{ __('أضف صفحة أولاً من قسم الصفحات ثم ابدأ بتسجيل الإعلانات.') }}
                </div>
            @else
                <div class="board">
                    @foreach ($brands as $brand)
                        @php($t = $byBrand->get($brand->id) ?? \App\Support\Totals::empty($totals->rate))
                        <div class="board-col">
                            <div class="board-head" style="background: {{ $brand->color }}">
                                <div class="name">{{ $brand->name }}</div>
                                <div class="sum">{{ __(':count إعلان', ['count' => num($t->entries)]) }} · {{ usd($t->spent) }}</div>
                                <a class="open" href="{{ route('brands.show', $brand) }}">{{ __('فتح') }}</a>
                            </div>

                            <div class="board-body">
                                @forelse ($brand->entries as $entry)
                                    <div class="board-row">
                                        <div class="what" title="{{ $entry->label }}">
                                            <span class="dot {{ $entry->status_tone }}"></span>{{ $entry->label }}
                                        </div>
                                        <div class="val">{{ usd($entry->spent) }}</div>
                                        <div class="when">{{ $entry->period_label }}</div>
                                        <div class="val"><small>{{ lyd($entry->spentLyd()) }}</small></div>
                                    </div>
                                @empty
                                    <div class="empty small">{{ __('لا إعلانات في هذه الفترة') }}</div>
                                @endforelse
                            </div>

                            <div class="board-foot">
                                <div class="line"><span>{{ __('الميزانية') }}</span><strong>{{ usd($t->budget) }}</strong></div>
                                <div class="line"><span>{{ __('المدفوع') }}</span><strong>{{ usd($t->paid()) }}</strong></div>
                                <div class="line total">
                                    <span>{{ __('المتبقي') }}</span>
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
                    <div class="card-title">{{ __('المصروف الشهري') }}</div>
                    <div class="card-sub">{{ __('آخر 6 أشهر حسب تاريخ بداية الإعلان') }}</div>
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
                <div class="card-title">{{ __('ملخص الصفحات') }}</div>
            </div>
            <div class="card-body tight">
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>{{ __('الصفحة') }}</th>
                                <th>{{ __('المصروف') }}</th>
                                <th>{{ __('المدفوع') }}</th>
                                <th>{{ __('المتبقي') }}</th>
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
                                <td>{{ __('الإجمالي') }}</td>
                                <td class="money">{{ usd($totals->spent) }}</td>
                                <td class="money">{{ usd($totals->paid()) }}</td>
                                <td class="money">{{ usd($totals->remainingUsd()) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="card-foot small muted">
                {{ __('المتبقي بالدينار') }}: <strong class="ltr">{{ lyd($totals->remainingLyd()) }}</strong>
            </div>
        </div>
    </div>

    <div class="split mt-2">
        <div class="card">
            <div class="card-head">
                <div>
                    <div class="card-title">{{ __('الخزائن وبطاقات الدفع') }}</div>
                    <div class="card-sub">{{ __('كل خزينة بعملتها مع الشحن والخصم لنفس الشهر') }}</div>
                </div>
                <div class="actions">
                    <a class="btn btn-ghost btn-sm" href="{{ route('treasuries.index') }}">{{ __('إدارة الخزائن') }}</a>
                </div>
            </div>
            <div class="card-body">
                <div class="vault-grid vault-grid--fill">
                    @foreach ($treasuries as $row)
                        <div class="vault-card vault-card--{{ $row['treasury']->type }} {{ $row['status'] === 'inactive' ? 'is-off' : '' }}">
                            <div class="vc-top">
                                <span class="vc-chip">
                                    <x-icon :name="$row['treasury']->icon" />
                                    <span>{{ $row['treasury']->type === 'bank' ? 'MasterCard' : __('كاش') }}</span>
                                </span>
                                <span class="badge {{ $row['treasury']->status_tone }}">{{ $row['treasury']->status_label }}</span>
                            </div>
                            <div class="vc-name">{{ $row['treasury']->name }} · {{ __('الدفعات: :count', ['count' => num($row['payments'])]) }}</div>
                            <div class="vc-currency">{{ $row['treasury']->currency_label }}</div>
                            <div class="vc-balance">{{ $row['treasury']->money($row['balance']) }}</div>
                            <div class="vc-balance-sub">
                                {{ __('ما يعادلها') }}
                                {{ $row['treasury']->isUsd() ? lyd($row['balance_lyd']) : usd($row['balance_usd']) }}
                            </div>
                            <div class="vc-rows">
                                <div><span>{{ __('مشحون هذا الشهر') }}</span><strong class="pos">{{ $row['month_deposits'] > 0 ? '+' : '' }}{{ $row['treasury']->money($row['month_deposits']) }}</strong></div>
                                <div><span>{{ __('مخصوم هذا الشهر') }}</span><strong class="neg">{{ $row['month_withdrawals'] > 0 ? '-' : '' }}{{ $row['treasury']->money($row['month_withdrawals']) }}</strong></div>
                            </div>
                            <div class="vc-actions">
                                <a class="btn btn-sm"
                                   href="{{ route('treasuries.index', ['treasury' => $row['treasury']->id, 'op' => 'deposit']) }}#tx-form">
                                    <x-icon name="plus" /> {{ __('شحن') }}
                                </a>
                                <a class="btn btn-sm"
                                   href="{{ route('treasuries.index', ['treasury' => $row['treasury']->id, 'op' => 'withdraw']) }}#tx-form">
                                    <x-icon name="external" /> {{ __('خصم') }}
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-head">
                <div>
                    <div class="card-title">{{ __('أحدث الدفعات') }}</div>
                    <div class="card-sub">{{ __('آخر 5 دفعات مستلمة') }}</div>
                </div>
                <div class="actions">
                    <a class="btn btn-ghost btn-sm" href="{{ route('payments.index') }}">{{ __('كل الدفعات') }}</a>
                    <a class="btn btn-primary btn-sm" href="{{ route('payments.create') }}"><x-icon name="plus" /> {{ __('دفعة') }}</a>
                </div>
            </div>
            <div class="card-body tight">
                @if ($recentPayments->isEmpty())
                    <div class="empty"><strong>{{ __('لا دفعات مسجلة') }}</strong> {{ __('أضف دفعة أولى للعميل لتظهر هنا.') }}</div>
                @else
                    <div class="table-wrap">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>{{ __('الدفعة') }}</th>
                                    <th>{{ __('الصفحة') }}</th>
                                    <th>{{ __('المبلغ') }}</th>
                                    <th>{{ __('الخزينة') }}</th>
                                    <th>{{ __('التاريخ') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentPayments as $payment)
                                    <tr>
                                        <td><span class="badge badge-blue">{{ $payment->label }}</span></td>
                                        <td>{{ $payment->brand?->name ?? __('الحساب العام') }}</td>
                                        <td class="money">
                                            {{ $payment->currency === 'LYD' ? lyd($payment->amount) : usd($payment->amount) }}
                                        </td>
                                        <td class="muted small">{{ $payment->treasury?->name ?? '—' }}</td>
                                        <td class="muted nowrap">{{ $payment->paid_at?->format('d/m/Y') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
