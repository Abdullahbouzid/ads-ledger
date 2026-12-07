@extends('layouts.app')

@section('title', 'دفعة جديدة')
@section('subtitle', 'تسجيل دفعة مستلمة من العميل')

@section('content')
    <div class="page-head">
        <div>
            <div class="page-title">دفعة جديدة</div>
            <div class="page-sub">حدد الصفحة أو اتركها فارغة لتسجيلها على الحساب العام</div>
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
