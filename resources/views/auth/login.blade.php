@php($locale = app()->getLocale())
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
<<<<<<< HEAD
    <title>تسجيل الدخول · {{ \App\Models\Setting::companyName() }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
 <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">

=======
    <title>{{ __('تسجيل الدخول') }} · {{ \App\Models\Setting::companyName() }}</title>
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
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
>>>>>>> refs/remotes/origin/main
</head>
<body>
<div class="auth-wrap">
    <section class="auth-art">
        <div class="brand-mark">
            <div class="logo">{{ __('ع') }}</div>
            <div>
                <div class="name">{{ \App\Models\Setting::companyName() }}</div>
                <div class="tag">{{ __('إدارة الإعلانات الممولة') }}</div>
            </div>
        </div>

        <div>
<<<<<<< HEAD
            <h1>كل حملاتك الإعلانية في لوحة واحدة</h1>
            <p>
                سجّل مصاريف كل صفحة، تابع الدفعات المستلمة،
                واعرف المتبقي بالدولار والدينار في أي وقت.
            </p>
=======
            <h1>{{ __('كل حملاتك الإعلانية في لوحة واحدة') }}</h1>
            <p>{{ __('سجّل مصاريف كل صفحة، تابع الدفعات المستلمة، واعرف المتبقي بالدولار والدينار في أي وقت.') }}</p>
>>>>>>> refs/remotes/origin/main

            <div class="bullets">
                <div><span>1</span> {{ __('إعلانات مرتبطة بكل صفحة مع الفترة والمبلغ النهائي') }}</div>
                <div><span>2</span> {{ __('دفعات أولى وثانية وثالثة مع خزائن وسعر صرف لكل عملية') }}</div>
                <div><span>3</span> {{ __('تقارير شهرية وتصدير Excel جاهز للمشاركة') }}</div>
            </div>
        </div>

        <div class="small" style="color:#7f9bbd">
            © {{ now()->year }} {{ \App\Models\Setting::companyName() }}
        </div>
    </section>

    <section class="auth-panel">
        <div class="auth-card">
            <div class="auth-tools">
                <div class="lang-switch" role="group" aria-label="{{ __('اللغة') }}">
                    <a href="{{ route('locale.update', 'ar') }}" class="{{ $locale === 'ar' ? 'active' : '' }}">ع</a>
                    <a href="{{ route('locale.update', 'en') }}" class="{{ $locale === 'en' ? 'active' : '' }}">EN</a>
                </div>
                <button type="button" class="btn btn-icon theme-toggle" title="{{ __('الوضع الليلي') }}"
                        aria-label="{{ __('الوضع الليلي') }}" onclick="window.adsLedgerToggleTheme()">
                    <x-icon name="moon" class="icon-moon" style="width:18px;height:18px" />
                    <x-icon name="sun" class="icon-sun" style="width:18px;height:18px" />
                </button>
            </div>

            <h2>{{ __('تسجيل الدخول') }}</h2>
            <div class="sub">{{ __('أدخل بياناتك للوصول إلى لوحة المتابعة') }}</div>

            @if ($errors->any())
                <div class="flash error">
                    <x-icon name="trash" style="width:16px;height:16px" />
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="field">
<<<<<<< HEAD
                    <label class="label" for="email">البريد الإلكتروني</label>
                    <input
                        class="input ltr"
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="admin@example.com"
                    >
                </div>

                <div class="field mt-2">
                    <label class="label" for="password">كلمة المرور</label>
                    <input
                        class="input ltr"
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="••••••••"
                    >
=======
                    <label class="label" for="email">{{ __('البريد الإلكتروني') }}</label>
                    <input class="input ltr" id="email" type="email" name="email" value="{{ old('email') }}"
                           required autofocus autocomplete="username" placeholder="admin@example.com">
                </div>

                <div class="field mt-2">
                    <label class="label" for="password">{{ __('كلمة المرور') }}</label>
                    <input class="input ltr" id="password" type="password" name="password"
                           required autocomplete="current-password" placeholder="••••••••">
>>>>>>> refs/remotes/origin/main
                </div>

                <div class="mt-2" style="display:flex;align-items:center;gap:8px">
                    <input type="checkbox" name="remember" id="remember" value="1">
<<<<<<< HEAD
                    <label class="small muted" for="remember">
                        تذكرني على هذا الجهاز
                    </label>
                </div>

                <button
                    type="submit"
                    class="btn btn-primary mt-2"
                    style="width:100%;justify-content:center"
                >
                    دخول إلى اللوحة
=======
                    <label class="small muted" for="remember">{{ __('تذكرني على هذا الجهاز') }}</label>
                </div>

                <button type="submit" class="btn btn-primary mt-2" style="width:100%;justify-content:center">
                    {{ __('دخول إلى اللوحة') }}
>>>>>>> refs/remotes/origin/main
                </button>
            </form>

            <div class="demo-hint">
<<<<<<< HEAD
                بيانات تجريبية:
                <code>admin@example.com</code>
                /
                <code>password</code>
=======
                {{ __('بيانات تجريبية') }}: <code>admin@example.com</code> / <code>password</code>
>>>>>>> refs/remotes/origin/main
            </div>
        </div>
    </section>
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