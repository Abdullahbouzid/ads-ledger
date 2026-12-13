<?php ($locale = app()->getLocale()); ?>
<!DOCTYPE html>
<html lang="<?php echo e($locale); ?>" dir="<?php echo e($locale === 'ar' ? 'rtl' : 'ltr'); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e(__('تسجيل الدخول')); ?> · <?php echo e(\App\Models\Setting::companyName()); ?></title>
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
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>?v=<?php echo e(filemtime(public_path('css/app.css'))); ?>">
</head>
<body>
<div class="auth-wrap">
    <section class="auth-art">
        <div class="brand-mark">
            <div class="logo"><?php echo e(__('ع')); ?></div>
            <div>
                <div class="name"><?php echo e(\App\Models\Setting::companyName()); ?></div>
                <div class="tag"><?php echo e(__('إدارة الإعلانات الممولة')); ?></div>
            </div>
        </div>

        <div>
            <h1><?php echo e(__('كل حملاتك الإعلانية في لوحة واحدة')); ?></h1>
            <p><?php echo e(__('سجّل مصاريف كل صفحة، تابع الدفعات المستلمة، واعرف المتبقي بالدولار والدينار في أي وقت.')); ?></p>

            <div class="bullets">
                <div><span>1</span> <?php echo e(__('إعلانات مرتبطة بكل صفحة مع الفترة والمبلغ النهائي')); ?></div>
                <div><span>2</span> <?php echo e(__('دفعات أولى وثانية وثالثة مع خزائن وسعر صرف لكل عملية')); ?></div>
                <div><span>3</span> <?php echo e(__('تقارير شهرية وتصدير Excel جاهز للمشاركة')); ?></div>
            </div>
        </div>

        <div class="small" style="color:#7f9bbd">© <?php echo e(now()->year); ?> <?php echo e(\App\Models\Setting::companyName()); ?></div>
    </section>

    <section class="auth-panel">
        <div class="auth-card">
            <div class="auth-tools">
                <div class="lang-switch" role="group" aria-label="<?php echo e(__('اللغة')); ?>">
                    <a href="<?php echo e(route('locale.update', 'ar')); ?>" class="<?php echo e($locale === 'ar' ? 'active' : ''); ?>">ع</a>
                    <a href="<?php echo e(route('locale.update', 'en')); ?>" class="<?php echo e($locale === 'en' ? 'active' : ''); ?>">EN</a>
                </div>
                <button type="button" class="btn btn-icon theme-toggle" title="<?php echo e(__('الوضع الليلي')); ?>"
                        aria-label="<?php echo e(__('الوضع الليلي')); ?>" onclick="window.adsLedgerToggleTheme()">
                    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'moon','class' => 'icon-moon','style' => 'width:18px;height:18px']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'moon','class' => 'icon-moon','style' => 'width:18px;height:18px']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
                    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'sun','class' => 'icon-sun','style' => 'width:18px;height:18px']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'sun','class' => 'icon-sun','style' => 'width:18px;height:18px']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
                </button>
            </div>

            <h2><?php echo e(__('تسجيل الدخول')); ?></h2>
            <div class="sub"><?php echo e(__('أدخل بياناتك للوصول إلى لوحة المتابعة')); ?></div>

            <?php if($errors->any()): ?>
                <div class="flash error">
                    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'trash','style' => 'width:16px;height:16px']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'trash','style' => 'width:16px;height:16px']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
                    <span><?php echo e($errors->first()); ?></span>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('login')); ?>">
                <?php echo csrf_field(); ?>

                <div class="field">
                    <label class="label" for="email"><?php echo e(__('البريد الإلكتروني')); ?></label>
                    <input class="input ltr" id="email" type="email" name="email" value="<?php echo e(old('email')); ?>"
                           required autofocus autocomplete="username" placeholder="admin@example.com">
                </div>

                <div class="field mt-2">
                    <label class="label" for="password"><?php echo e(__('كلمة المرور')); ?></label>
                    <input class="input ltr" id="password" type="password" name="password"
                           required autocomplete="current-password" placeholder="••••••••">
                </div>

                <div class="mt-2" style="display:flex;align-items:center;gap:8px">
                    <input type="checkbox" name="remember" id="remember" value="1">
                    <label class="small muted" for="remember"><?php echo e(__('تذكرني على هذا الجهاز')); ?></label>
                </div>

                <button type="submit" class="btn btn-primary mt-2" style="width:100%;justify-content:center">
                    <?php echo e(__('دخول إلى اللوحة')); ?>

                </button>
            </form>

            <div class="demo-hint">
                <?php echo e(__('بيانات تجريبية')); ?>: <code>admin@example.com</code> / <code>password</code>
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
<?php /**PATH /home/u248377748/domains/famous-olivedrab-cobra-62.hostingersite.com/public_html/resources/views/auth/login.blade.php ENDPATH**/ ?>