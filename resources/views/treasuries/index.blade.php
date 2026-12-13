@extends('layouts.app')

@section('title', __('الخزائن'))
@section('subtitle', __('وسائل الدفع وأرصدتها بالدينار الليبي'))

@section('content')
    <div class="page-head">
        <div>
            <div class="page-title">{{ __('الخزائن') }}</div>
            <div class="page-sub">{{ __(':count خزينة · الدفعات مجمّعة بسعر صرف كل دفعة', ['count' => num($treasuries->count())]) }}</div>
        </div>
        <div class="actions">
            <a class="btn btn-primary" href="{{ route('treasuries.create') }}"><x-icon name="plus" /> {{ __('خزينة جديدة') }}</a>
        </div>
    </div>

    <div class="treasury-grid">
        @foreach ($treasuries as $row)
            <div class="treasury-card {{ $row['treasury']->is_active ? '' : 'is-off' }}">
                <div class="tc-head">
                    <span class="tc-icon"><x-icon :name="$row['treasury']->icon" /></span>
                    <div>
                        <div class="tc-name">{{ $row['treasury']->name }}</div>
                        <div class="tc-meta">{{ $row['treasury']->type_label }} · {{ __(':count دفعة', ['count' => num($row['payments'])]) }}</div>
                    </div>
                    <div class="tc-actions">
                        <a class="btn btn-icon" href="{{ route('treasuries.edit', $row['treasury']) }}"><x-icon name="edit" /></a>
                        <form method="POST" action="{{ route('treasuries.destroy', $row['treasury']) }}"
                              onsubmit="return confirm('{{ __('حذف الخزينة؟ ستبقى الدفعات بدون خزينة.') }}')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-icon danger" type="submit"><x-icon name="trash" /></button>
                        </form>
                    </div>
                </div>

                <div class="tc-value">{{ lyd($row['balance']) }}</div>
                <div class="tc-sub">{{ __('الرصيد الافتتاحي') }} {{ lyd($row['treasury']->opening_balance) }}</div>

                <div class="tc-foot">
                    <div><span>{{ __('مُحصّل بالدينار') }}</span><strong>{{ lyd($row['lyd']) }}</strong></div>
                    <div><span>{{ __('مُحصّل بالدولار') }}</span><strong>{{ usd($row['usd']) }}</strong></div>
                </div>

                <a class="tc-link" href="{{ route('treasuries.index', ['treasury' => $row['treasury']->id]) }}">
                    {{ __('عرض دفعات الخزينة') }}
                </a>
            </div>
        @endforeach
    </div>

    <div class="card mt-2">
        <div class="card-head">
            <div>
                <div class="card-title">{{ __('دفعات الخزائن') }}</div>
                <div class="card-sub">{{ __('كل الدفعات المسجلة ووسيلة الدفع المستخدمة') }}</div>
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
            @if ($payments->isEmpty())
                <div class="empty">
                    <strong>{{ __('لا دفعات') }}</strong>
                    {{ __('سجّل دفعة واختر الخزينة لتظهر هنا.') }}
                </div>
            @else
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>{{ __('الدفعة') }}</th>
                                <th>{{ __('الصفحة') }}</th>
                                <th>{{ __('الخزينة') }}</th>
                                <th>{{ __('المبلغ') }}</th>
                                <th class="col-rate">{{ __('سعر الصرف') }}</th>
                                <th>{{ __('بالدينار') }}</th>
                                <th>{{ __('التاريخ') }}</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($payments as $payment)
                                <tr>
                                    <td><span class="badge badge-blue">{{ $payment->label }}</span></td>
                                    <td>{{ $payment->brand?->name ?? __('الحساب العام') }}</td>
                                    <td class="muted small">{{ $payment->treasury?->name ?? '—' }}</td>
                                    <td class="money">
                                        {{ $payment->currency === 'LYD' ? lyd($payment->amount) : usd($payment->amount) }}
                                    </td>
                                    <td class="num muted col-rate">{{ rate_label($payment->rate()) }}</td>
                                    <td class="money">{{ lyd($payment->lydAmount()) }}</td>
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
