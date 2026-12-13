<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>تسجيل الدخول · {{ \App\Models\Setting::companyName() }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
 <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">

</head>
<body>
<div class="auth-wrap">
    <section class="auth-art">
        <div class="brand-mark">
            <div class="logo">ع</div>
            <div>
                <div class="name">{{ \App\Models\Setting::companyName() }}</div>
                <div class="tag">إدارة الإعلانات الممولة</div>
            </div>
        </div>

        <div>
            <h1>كل حملاتك الإعلانية في لوحة واحدة</h1>
            <p>
                سجّل مصاريف كل صفحة، تابع الدفعات المستلمة،
                واعرف المتبقي بالدولار والدينار في أي وقت.
            </p>

            <div class="bullets">
                <div><span>1</span> إعلانات مرتبطة بكل صفحة مع الفترة والمبلغ النهائي</div>
                <div><span>2</span> دفعات أولى وثانية وثالثة وتحويل تلقائي للدينار</div>
                <div><span>3</span> تقارير شهرية وتصدير Excel جاهز للمشاركة</div>
            </div>
        </div>

        <div class="small" style="color:#7f9bbd">
            © {{ now()->year }} {{ \App\Models\Setting::companyName() }}
        </div>
    </section>

    <section class="auth-panel">
        <div class="auth-card">
            <h2>تسجيل الدخول</h2>
            <div class="sub">أدخل بياناتك للوصول إلى لوحة المتابعة</div>

            @if ($errors->any())
                <div class="flash error">
                    <x-icon name="trash" style="width:16px;height:16px" />
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="field">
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
                </div>

                <div class="mt-2" style="display:flex;align-items:center;gap:8px">
                    <input type="checkbox" name="remember" id="remember" value="1">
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
                </button>
            </form>

            <div class="demo-hint">
                بيانات تجريبية:
                <code>admin@example.com</code>
                /
                <code>password</code>
            </div>
        </div>
    </section>
</div>
</body>
</html>