@extends('layouts.app')

@section('title', 'صفحة جديدة')
@section('subtitle', 'إضافة صفحة إعلانية إلى النظام')

@section('content')
    <div class="page-head">
        <div>
            <div class="page-title">صفحة جديدة</div>
            <div class="page-sub">الاسم واللون يظهران في لوحة المتابعة والتقارير</div>
        </div>
        <div class="actions">
            <a class="btn btn-ghost" href="{{ route('brands.index') }}">رجوع</a>
        </div>
    </div>

    <div class="card" style="max-width:820px">
        <div class="card-body">
            @include('brands._form')
        </div>
    </div>
@endsection
