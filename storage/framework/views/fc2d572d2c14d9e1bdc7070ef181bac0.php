<?php $__env->startSection('title', __('الصفحات')); ?>
<?php $__env->startSection('subtitle', __('إدارة الصفحات والحسابات الإعلانية')); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-head">
        <div>
            <div class="page-title"><?php echo e(__('الصفحات')); ?></div>
            <div class="page-sub"><?php echo e(__(':count صفحة مسجلة', ['count' => num($brands->count())])); ?></div>
        </div>
        <div class="actions">
            <a class="btn btn-primary" href="<?php echo e(route('brands.create')); ?>"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'plus']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'plus']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> <?php echo e(__('صفحة جديدة')); ?></a>
        </div>
    </div>

    <?php if($brands->isEmpty()): ?>
        <div class="card">
            <div class="empty">
                <strong><?php echo e(__('لا توجد صفحات')); ?></strong>
                <?php echo e(__('أضف أول صفحة (مثل فلافل القدس أو فرع الزين) لتبدأ بتسجيل الإعلانات.')); ?>

            </div>
        </div>
    <?php else: ?>
        <div class="brand-grid">
            <?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php ($t = $byBrand->get($brand->id) ?? \App\Support\Totals::empty(\App\Models\Setting::exchangeRate())); ?>
                <div class="brand-card">
                    <div class="top" style="background: <?php echo e($brand->color); ?>">
                        <div class="name"><?php echo e($brand->name); ?></div>
                        <div class="meta">
                            <?php echo e(__(':count إعلان', ['count' => num($brand->entries_count)])); ?>

                            <?php if (! ($brand->is_active)): ?> · <?php echo e(__('غير نشطة')); ?> <?php endif; ?>
                        </div>
                    </div>
                    <div class="body">
                        <div class="kv"><span><?php echo e(__('المصروف')); ?></span><strong><?php echo e(usd($t->spent)); ?></strong></div>
                        <div class="kv"><span><?php echo e(__('المدفوع')); ?></span><strong><?php echo e(usd($t->paid())); ?></strong></div>
                        <div class="kv">
                            <span><?php echo e(__('المتبقي')); ?></span>
                            <strong class="<?php echo e($t->remainingUsd() > 0 ? 'negative' : 'positive'); ?>">
                                <?php echo e(usd($t->remainingUsd())); ?>

                            </strong>
                        </div>
                        <div class="kv"><span><?php echo e(__('المتبقي بالدينار')); ?></span><strong><?php echo e(lyd($t->remainingLyd())); ?></strong></div>
                    </div>
                    <div class="foot">
                        <a class="btn btn-ghost btn-sm" href="<?php echo e(route('brands.show', $brand)); ?>"><?php echo e(__('فتح الصفحة')); ?></a>
                        <a class="btn btn-icon" href="<?php echo e(route('brands.edit', $brand)); ?>"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'edit']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'edit']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></a>
                        <form method="POST" action="<?php echo e(route('brands.destroy', $brand)); ?>"
                              onsubmit="return confirm('<?php echo e(__('سيتم حذف الصفحة وكل إعلاناتها ودفعاتها. متابعة؟')); ?>')">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button class="btn btn-icon danger" type="submit"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'trash']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'trash']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></button>
                        </form>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u248377748/domains/famous-olivedrab-cobra-62.hostingersite.com/public_html/resources/views/brands/index.blade.php ENDPATH**/ ?>