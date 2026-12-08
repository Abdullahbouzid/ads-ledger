<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'لوحة المتابعة') · {{ \App\Models\Setting::companyName() }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
      <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">

</head>
<body>
<div class="app">
    <aside class="sidebar" id="sidebar">
        <div class="brand-mark">
            <div class="logo">ع</div>
            <div>
                <div class="name">{{ \App\Models\Setting::companyName() }}</div>
                <div class="tag">إدارة الإعلانات الممولة</div>
            </div>
        </div>

        <nav class="nav">
            <div class="nav-label">المتابعة</div>
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <x-icon name="grid" /> لوحة المتابعة
            </a>
            <a class="nav-link {{ request()->routeIs('entries.*') ? 'active' : '' }}" href="{{ route('entries.index') }}">
                <x-icon name="list" /> الإعلانات
            </a>
            <a class="nav-link {{ request()->routeIs('payments.*') ? 'active' : '' }}" href="{{ route('payments.index') }}">
                <x-icon name="wallet" /> الدفعات
            </a>
            <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">
                <x-icon name="chart" /> التقارير
            </a>

            <div class="nav-label">الإدارة</div>
            <a class="nav-link {{ request()->routeIs('brands.*') ? 'active' : '' }}" href="{{ route('brands.index') }}">
                <x-icon name="layers" /> الصفحات
            </a>
            <a class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}" href="{{ route('settings.edit') }}">
                <x-icon name="gear" /> الإعدادات
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="user-chip">
                <div class="avatar">{{ mb_substr(auth()->user()->name ?? 'م', 0, 1) }}</div>
                <div class="meta">
                    <strong>{{ auth()->user()->name ?? '' }}</strong>
                    {{ auth()->user()->email ?? '' }}
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout">
                    <x-icon name="logout" style="width:16px;height:16px" /> تسجيل الخروج
                </button>
            </form>
        </div>
    </aside>

    <div class="main">
        <header class="topbar">
            <button type="button" class="btn btn-icon menu-toggle" onclick="document.getElementById('sidebar').classList.toggle('open')">
                <x-icon name="menu" style="width:20px;height:20px" />
            </button>
            <div>
                <div class="topbar-title">@yield('title', 'لوحة المتابعة')</div>
                <div class="topbar-sub">@yield('subtitle', 'متابعة الإعلانات الممولة والصفحات والدفعات')</div>
            </div>
            <div class="spacer"></div>
            <div class="small muted nowrap">{{ now()->translatedFormat('l، j F Y') }}</div>
        </header>

        <main class="content">
            @include('partials.flash')
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
