@extends('layouts.app')

@section('title', __('إعلان جديد'))
@section('subtitle', __('تسجيل إعلان ممول جديد'))

@section('content')
    <div class="page-head">
        <div>
            <div class="page-title">{{ __('إعلان جديد') }}</div>
            <div class="page-sub">{{ __('سجّل المبلغ المخصص والمبلغ النهائي المصروف والفترة وسعر الصرف') }}</div>
        </div>
        <div class="actions">
            <a class="btn btn-ghost" href="{{ route('entries.index') }}">{{ __('رجوع') }}</a>
        </div>
    </div>

    <div class="card" style="max-width:980px">
        <div class="card-body">
            @include('entries._form')
        </div>
    </div>
@endsection
