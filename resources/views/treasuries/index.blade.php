@extends('layouts.app')

@section('title', __('الخزائن'))
@section('subtitle', __('أرصدة وسائل الدفع مع الشحن والخصم وحركات الدفعات'))

@section('content')
    @php
        $usdTotal = $treasuries->where('currency', 'USD')->sum('balance');
        $lydTotal = $treasuries->where('currency', 'LYD')->sum('balance');
        $monthDeposits = $treasuries->sum(fn ($row) => $row['treasury']->monthDeposits('USD'));
        $monthWithdrawals = $treasuries->sum(fn ($row) => $row['treasury']->monthWithdrawals('USD'));
    @endphp

    <div class="page-head">
        <div>
            <div class="page-title">{{ __('الخزائن') }}</div>
            <div class="page-sub">{{ __(':count خزينة · كل خزينة بعملتها مع حركات الشحن والخصم والدفعات', ['count' => num($treasuries->count())]) }}</div>
        </div>
        <div class="actions">
            <a class="btn btn-primary" href="{{ route('treasuries.create') }}"><x-icon name="plus" /> {{ __('خزينة جديدة') }}</a>
        </div>
    </div>

    <div class="stats">
        <div class="stat">
            <div class="stat-icon"><x-icon name="coins" /></div>
            <div class="stat-label">{{ __('أرصدة الدولار') }}</div>
            <div class="stat-value">{{ usd($usdTotal) }}</div>
            <div class="stat-hint">{{ __('خزائن العملة الأجنبية (البطاقات)') }}</div>
        </div>
        <div class="stat tone-amber">
            <div class="stat-icon"><x-icon name="wallet" /></div>
            <div class="stat-label">{{ __('أرصدة الدينار') }}</div>
            <div class="stat-value">{{ lyd($lydTotal) }}</div>
            <div class="stat-hint">{{ __('خزائن الكاش') }}</div>
        </div>
        <div class="stat tone-green">
            <div class="stat-icon"><x-icon name="download" /></div>
            <div class="stat-label">{{ __('مشحون هذا الشهر') }}</div>
            <div class="stat-value">{{ usd($monthDeposits) }}</div>
            <div class="stat-hint">{{ __('شحن يدوي + دفعات') }}</div>
        </div>
        <div class="stat tone-red">
            <div class="stat-icon"><x-icon name="external" /></div>
            <div class="stat-label">{{ __('مخصوم هذا الشهر') }}</div>
            <div class="stat-value">{{ usd($monthWithdrawals) }}</div>
            <div class="stat-hint">{{ __('خصم يدوي + دفعات') }}</div>
        </div>
    </div>

    <div class="vault-grid">
        @foreach ($treasuries as $row)
            @php($treasury = $row['treasury'])
            <div class="vault-card vault-card--{{ $treasury->type }} {{ $row['status'] === 'inactive' ? 'is-off' : '' }}">
                <div class="vc-top">
                    <span class="vc-chip">
                        <x-icon :name="$treasury->icon" />
                        <span>{{ $treasury->type === 'bank' ? 'MasterCard' : __('كاش') }}</span>
                    </span>
                    <span class="badge {{ $treasury->status_tone }}">{{ $treasury->status_label }}</span>
                </div>

                <div class="vc-name">{{ $treasury->name }}</div>
                <div class="vc-currency">{{ $treasury->currency_label }}</div>
                <div class="vc-balance">{{ $treasury->money($row['balance']) }}</div>
                <div class="vc-balance-sub">
                    {{ __('ما يعادلها') }}
                    {{ $treasury->isUsd() ? lyd($row['balance_lyd']) : usd($row['balance_usd']) }}
                </div>

                <div class="vc-rows">
                    <div><span>{{ __('الرصيد الافتتاحي') }}</span><strong>{{ $treasury->money($treasury->opening()) }}</strong></div>
                    <div><span>{{ __('مشحون') }}</span><strong class="pos">{{ $row['deposits'] > 0 ? '+' : '' }}{{ $treasury->money($row['deposits']) }}</strong></div>
                    <div><span>{{ __('مخصوم') }}</span><strong class="neg">{{ $row['withdrawals'] > 0 ? '-' : '' }}{{ $treasury->money($row['withdrawals']) }}</strong></div>
                    <div><span>{{ __('الدفعات المرتبطة') }}</span><strong>{{ num($row['payments']) }}</strong></div>
                </div>

                <div class="vc-actions">
                    <a class="btn btn-sm"
                       href="{{ route('treasuries.index', ['treasury' => $treasury->id, 'op' => 'deposit']) }}#tx-form">
                        <x-icon name="plus" /> {{ __('شحن') }}
                    </a>
                    <a class="btn btn-sm btn-ghost"
                       href="{{ route('treasuries.index', ['treasury' => $treasury->id, 'op' => 'withdraw']) }}#tx-form">
                        <x-icon name="external" /> {{ __('خصم') }}
                    </a>
                    <a class="btn btn-sm btn-ghost" href="{{ route('treasuries.edit', $treasury) }}">
                        <x-icon name="edit" /> {{ __('تعديل') }}
                    </a>
                </div>
            </div>
        @endforeach
    </div>

    <div class="grid-2 mt-2">
        <div class="card" id="tx-form">
            <div class="card-head">
                <div>
                    <div class="card-title">{{ __('حركة الخزينة') }}</div>
                    <div class="card-sub">{{ __('شحن رصيد أو خصم مصروف بعملة الخزينة المختارة') }}</div>
                </div>
            </div>
            <div class="card-body">
                @if ($treasuries->isEmpty())
                    <div class="empty">
                        <strong>{{ __('لا خزائن بعد') }}</strong>
                        {{ __('أضف خزينة أولاً لتسجيل الشحن والخصم.') }}
                    </div>
                @else
                    @php($first = $treasuries->first()['treasury'])
                    @php($current = $selected ? $treasuries->firstWhere(fn ($row) => $row['treasury']->id === $selected) : null)
                    @php($currentTreasury = $current['treasury'] ?? $first)
                    <form method="POST"
                          action="{{ route('treasuries.transactions.store', $currentTreasury) }}"
                          class="form-grid" id="tx-form-el">
                        @csrf

                        <div class="field">
                            <label class="label" for="tx-treasury">{{ __('الخزينة') }}</label>
                            <select class="select" id="tx-treasury" name="treasury_picker" required>
                                @foreach ($treasuries as $row)
                                    <option value="{{ $row['treasury']->id }}"
                                            data-action="{{ route('treasuries.transactions.store', $row['treasury']) }}"
                                            data-currency="{{ $row['treasury']->currency }}"
                                            @selected($currentTreasury->id === $row['treasury']->id)>
                                        {{ $row['treasury']->name }} — {{ $row['treasury']->currency_short }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="field">
                            <label class="label" for="tx-type">{{ __('نوع العملية') }}</label>
                            <select class="select" id="tx-type" name="type" required>
                                <option value="deposit" @selected($operation === 'deposit')>{{ __('شحن (إضافة رصيد)') }}</option>
                                <option value="withdraw" @selected($operation === 'withdraw')>{{ __('خصم (مصروف من البطاقة)') }}</option>
                            </select>
                        </div>

                        <div class="field">
                            <label class="label" for="tx-amount">{{ __('المبلغ') }}</label>
                            <input class="input num" id="tx-amount" name="amount" type="number" step="0.01" min="0.01" required
                                   value="{{ old('amount') }}">
                            @error('amount') <div class="error">{{ $message }}</div> @enderror
                        </div>

                        <div class="field">
                            <label class="label" for="tx-currency">{{ __('العملة') }}</label>
                            <select class="select" id="tx-currency" name="currency" required>
                                <option value="USD" @selected(old('currency', $currentTreasury->currency) === 'USD')>{{ __('دولار (USD)') }}</option>
                                <option value="LYD" @selected(old('currency', $currentTreasury->currency) === 'LYD')>{{ __('دينار ليبي (LYD)') }}</option>
                            </select>
                        </div>

                        <div class="field">
                            <label class="label" for="tx-date">{{ __('التاريخ') }}</label>
                            <input class="input num" id="tx-date" name="occurred_at" type="date" required
                                   value="{{ old('occurred_at', now()->toDateString()) }}">
                            @error('occurred_at') <div class="error">{{ $message }}</div> @enderror
                        </div>

                        <div class="field">
                            <label class="label" for="tx-note">{{ __('ملاحظات') }}</label>
                            <input class="input" id="tx-note" name="note" maxlength="500" value="{{ old('note') }}"
                                   placeholder="{{ __('شحن البطاقة · دفع حملة …') }}">
                        </div>

                        <div class="form-actions full">
                            <button class="btn btn-primary" type="submit"><x-icon name="check" /> {{ __('تسجيل الحركة') }}</button>
                        </div>
                    </form>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-head">
                <div>
                    <div class="card-title">{{ __('حركات الخزائن') }}</div>
                    <div class="card-sub">{{ __('شحن وخصم يدوي + حركات ناتجة عن دفعات الصفحات') }}</div>
                </div>
                <div class="actions">
                    <form method="GET" action="{{ route('treasuries.index') }}" class="filter-bar">
                        <select class="select" name="treasury" onchange="this.form.submit()">
                            <option value="">{{ __('كل الخزائن') }}</option>
                            @foreach ($treasuries as $row)
                                <option value="{{ $row['treasury']->id }}" @selected($selected === $row['treasury']->id)>
                                    {{ $row['treasury']->name }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>
            </div>
            <div class="card-body tight">
                @if ($transactions->isEmpty())
                    <div class="empty">
                        <strong>{{ __('لا حركات') }}</strong>
                        {{ __('سجّل أول عملية شحن أو خصم من النموذج المجاور.') }}
                    </div>
                @else
                    <div class="table-wrap">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>{{ __('الخزينة') }}</th>
                                    <th>{{ __('العملية') }}</th>
                                    <th>{{ __('المبلغ') }}</th>
                                    <th>{{ __('المصدر') }}</th>
                                    <th>{{ __('التاريخ') }}</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($transactions as $tx)
                                    <tr>
                                        <td>
                                            <div>{{ $tx->treasury?->name }}</div>
                                            <div class="muted small">
                                                <span class="badge badge-gray">{{ $tx->currency }}</span>
                                                {{ $tx->description }}
                                            </div>
                                        </td>
                                        <td><span class="badge {{ $tx->type_tone }}">{{ $tx->type_label }}</span></td>
                                        <td class="money {{ $tx->is_deposit ? 'pos' : 'neg' }}">
                                            {{ $tx->is_deposit ? '+' : '-' }}{{ $tx->amount_label }}
                                        </td>
                                        <td>
                                            @if ($tx->is_from_payment)
                                                <a class="badge badge-blue" href="{{ route('payments.edit', $tx->payment_id) }}">
                                                    {{ __('دفعة صفحة') }}
                                                </a>
                                            @else
                                                <span class="badge badge-gray">{{ __('يدوي') }}</span>
                                            @endif
                                        </td>
                                        <td class="nowrap muted">{{ $tx->occurred_at?->format('d/m/Y') }}</td>
                                        <td class="actions">
                                            @unless ($tx->is_from_payment)
                                                <form method="POST"
                                                      action="{{ route('treasuries.transactions.destroy', [$tx->treasury, $tx]) }}"
                                                      onsubmit="return confirm('{{ __('حذف هذه الحركة؟') }}')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-icon danger" type="submit"><x-icon name="trash" /></button>
                                                </form>
                                            @endunless
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="card mt-2">
        <div class="card-head">
            <div>
                <div class="card-title">{{ __('دفعات الخزائن') }}</div>
                <div class="card-sub">{{ __('كل دفعة تُخصم من البطاقة وتُشحن إلى خزينة الدينار') }}</div>
            </div>
            <div class="actions">
                <a class="btn btn-ghost btn-sm" href="{{ route('payments.create') }}">
                    <x-icon name="plus" /> {{ __('دفعة جديدة') }}
                </a>
                <a class="btn btn-ghost btn-sm" href="{{ route('payments.index') }}">{{ __('كل الدفعات') }}</a>
            </div>
        </div>
        <div class="card-body tight">
            @if ($payments->isEmpty())
                <div class="empty">
                    <strong>{{ __('لا دفعات') }}</strong>
                    {{ __('سجّل دفعة واختر الصفحة والخزائن لتظهر هنا.') }}
                </div>
            @else
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>{{ __('الدفعة') }}</th>
                                <th>{{ __('الصفحة') }}</th>
                                <th>{{ __('بطاقة الدفع') }}</th>
                                <th>{{ __('خزينة الدينار') }}</th>
                                <th>{{ __('المبلغ') }}</th>
                                <th>{{ __('التاريخ') }}</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($payments as $payment)
                                <tr>
                                    <td><span class="badge badge-blue">{{ $payment->label }}</span></td>
                                    <td>{{ $payment->brand?->name ?? __('الحساب العام') }}</td>
                                    <td class="muted small">
                                        <span class="badge badge-gray">{{ $payment->treasury?->currency_short ?? 'USD' }}</span>
                                        {{ $payment->treasury?->name ?? '—' }}
                                    </td>
                                    <td class="muted small">
                                        <span class="badge badge-gray">{{ $payment->settlementTreasury?->currency_short ?? 'LYD' }}</span>
                                        {{ $payment->settlementTreasury?->name ?? '—' }}
                                    </td>
                                    <td class="money">
                                        {{ usd($payment->usdAmount()) }}
                                        <div class="muted small">{{ lyd($payment->lydAmount()) }}</div>
                                    </td>
                                    <td class="nowrap muted">{{ $payment->paid_at?->format('d/m/Y') }}</td>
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
        @if ($payments->hasPages())
            <div class="card-foot">{{ $payments->links() }}</div>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            var picker = document.getElementById('tx-treasury');
            var form = document.getElementById('tx-form-el');
            var currency = document.getElementById('tx-currency');
            if (!picker || !form) return;

            picker.addEventListener('change', function () {
                var option = picker.options[picker.selectedIndex];
                if (option.dataset.action) form.action = option.dataset.action;
                if (option.dataset.currency && currency) currency.value = option.dataset.currency;
            });
        })();
    </script>
@endpush
