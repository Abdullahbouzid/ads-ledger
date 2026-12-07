@extends('layouts.app')

@section('title', 'تعديل الدفعة')
@section('subtitle', $payment->label)

@section('content')
    <div class="page-head">
        <div>
            <div class="page-title">تعديل الدفعة</div>
            <div class="page-sub">
                {{ $payment->brand?->name ?? 'الحساب العام' }} · {{ $payment->paid_at?->format('d/m/Y') }}
            </div>
        </div>
        <div class="actions">
            <a class="btn btn-ghost" href="{{ route('payments.index') }}">رجوع</a>
        </div>
    </div>

    <div class="card" style="max-width:900px">
        <div class="card-body">
            @include('payments._form')
        </div>
    </div>
@endsection
