@extends('layouts.app')

@section('title', __('تعديل الدفعة'))
@section('subtitle', $payment->label)

@section('content')
    <div class="page-head">
        <div>
            <div class="page-title">{{ __('تعديل الدفعة') }}</div>
            <div class="page-sub">{{ $payment->brand?->name ?? __('الحساب العام') }}</div>
        </div>
        <div class="actions">
            <a class="btn btn-ghost" href="{{ route('payments.index') }}">{{ __('رجوع') }}</a>
        </div>
    </div>

    <div class="card" style="max-width:980px">
        <div class="card-body">
            @include('payments._form')
        </div>
    </div>
@endsection
