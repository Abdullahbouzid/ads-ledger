@extends('layouts.app')

@section('title', __('دفعة جديدة'))
@section('subtitle', __('تسجيل دفعة مستلمة'))

@section('content')
    <div class="page-head">
        <div>
            <div class="page-title">{{ __('دفعة جديدة') }}</div>
            <div class="page-sub">{{ __('حدّد الصفحة والخزينة والعملة وسعر الصرف') }}</div>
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
