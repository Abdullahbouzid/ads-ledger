@php($locale = app()->getLocale())
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('لوحة المتابعة')) · {{ \App\Models\Setting::companyName() }}</title>
    <script>
        (function () {
            try {
                var theme = localStorage.getItem('theme');
                if (theme === 'dark' || theme === 'light') {
                    document.documentElement.dataset.theme = theme;
                }
            } catch (e) {}
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
<<<<<<< HEAD
 <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">

=======
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
>>>>>>> refs/remotes/origin/main
</head>
<body>
<div class="app">
    <aside class="sidebar" id="sidebar">
        <div class="brand-mark">
            <div class="logo">{{ __('ع') }}</div>
            <div>
                <div class="name">{{ \App\Models\Setting::companyName() }}</div>
                <div class="tag">{{ __('إدارة الإعلانات الممولة') }}</div>
            </div>
        </div>

        <nav class="nav">
            <div class="nav-label">{{ __('المتابعة') }}</div>
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <x-icon name="grid" /> {{ __('لوحة المتابعة') }}
            </a>
            <a class="nav-link {{ request()->routeIs('entries.*') ? 'active' : '' }}" href="{{ route('entries.index') }}">
                <x-icon name="list" /> {{ __('الإعلانات') }}
            </a>
            <a class="nav-link {{ request()->routeIs('payments.*') ? 'active' : '' }}" href="{{ route('payments.index') }}">
                <x-icon name="wallet" /> {{ __('الدفعات') }}
            </a>
            <a class="nav-link {{ request()->routeIs('treasuries.*') ? 'active' : '' }}" href="{{ route('treasuries.index') }}">
                <x-icon name="box" /> {{ __('الخزائن') }}
            </a>
            <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">
                <x-icon name="chart" /> {{ __('التقارير') }}
            </a>

            <div class="nav-label">{{ __('الإدارة') }}</div>
            <a class="nav-link {{ request()->routeIs('brands.*') ? 'active' : '' }}" href="{{ route('brands.index') }}">
                <x-icon name="layers" /> {{ __('الصفحات') }}
            </a>
            <a class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}" href="{{ route('settings.edit') }}">
                <x-icon name="gear" /> {{ __('الإعدادات') }}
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
                    <x-icon name="logout" style="width:16px;height:16px" /> {{ __('تسجيل الخروج') }}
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
                <div class="topbar-title">@yield('title', __('لوحة المتابعة'))</div>
                <div class="topbar-sub">@yield('subtitle', __('متابعة الإعلانات الممولة والصفحات والدفعات'))</div>
            </div>
            <div class="spacer"></div>

            <div class="topbar-tools">
                <div class="lang-switch" role="group" aria-label="{{ __('اللغة') }}">
                    <a href="{{ route('locale.update', 'ar') }}" class="{{ $locale === 'ar' ? 'active' : '' }}">ع</a>
                    <a href="{{ route('locale.update', 'en') }}" class="{{ $locale === 'en' ? 'active' : '' }}">EN</a>
                </div>

                <button type="button" class="btn btn-icon theme-toggle" id="theme-toggle"
                        title="{{ __('الوضع الليلي') }}" aria-label="{{ __('الوضع الليلي') }}"
                        onclick="window.adsLedgerToggleTheme()">
                    <x-icon name="moon" class="icon-moon" style="width:18px;height:18px" />
                    <x-icon name="sun" class="icon-sun" style="width:18px;height:18px" />
                </button>
            </div>

            <div class="small muted nowrap date-chip">{{ long_date() }}</div>
        </header>

        <main class="content">
            @include('partials.flash')
            @yield('content')
        </main>
    </div>
</div>

<script>
    window.adsLedgerToggleTheme = function () {
        var root = document.documentElement;
        var next = root.dataset.theme === 'dark' ? 'light' : 'dark';
        root.dataset.theme = next;
        try { localStorage.setItem('theme', next); } catch (e) {}
    };
</script>
</body>
</html>
