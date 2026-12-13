<?php $__env->startSection('title', __('الإعدادات')); ?>
<?php $__env->startSection('subtitle', __('بيانات الشركة وسعر الصرف')); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-head">
        <div>
            <div class="page-title"><?php echo e(__('الإعدادات')); ?></div>
            <div class="page-sub"><?php echo e(__('تُستخدم هذه القيم في كل الحسابات والتقارير')); ?></div>
        </div>
    </div>

    <div class="split">
        <div class="card">
            <div class="card-head">
                <div class="card-title"><?php echo e(__('الإعدادات العامة')); ?></div>
            </div>
            <div class="card-body">
                <form method="POST" action="<?php echo e(route('settings.update')); ?>">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>

                    <div class="form-grid">
                        <div class="field full">
                            <label class="label" for="company_name"><?php echo e(__('اسم الشركة / الوكالة')); ?></label>
                            <input class="input" id="company_name" name="company_name" required maxlength="100"
                                   value="<?php echo e(old('company_name', $companyName)); ?>">
                            <?php $__errorArgs = ['company_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="field">
                            <label class="label" for="exchange_rate"><?php echo e(__('سعر صرف الدولار بالدينار الليبي')); ?></label>
                            <input class="input num" id="exchange_rate" name="exchange_rate" type="number" step="0.0001"
                                   min="0.0001" max="1000000" required value="<?php echo e(old('exchange_rate', $exchangeRate)); ?>">
                            <div class="help"><?php echo e(__('مثال: 4.85 يعني 1$ = 4.85 د.ل — يمكن استخدام الكسور')); ?></div>
                            <?php $__errorArgs = ['exchange_rate'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="field">
                            <label class="label"><?php echo e(__('تطبيق على السجلات القديمة')); ?></label>
                            <label class="input" style="display:flex;align-items:center;gap:8px;cursor:pointer">
                                <input type="checkbox" name="apply_to_existing" value="1">
                                <span class="small">
                                    <?php echo e(__('تثبيت هذا السعر لكل الإعلانات والدفعات التي بدون سعر صرف (:entries إعلان، :payments دفعة)', ['entries' => $entriesUsingDefault, 'payments' => $paymentsUsingDefault])); ?>

                                </span>
                            </label>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button class="btn btn-primary" type="submit"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'check']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'check']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> <?php echo e(__('حفظ الإعدادات')); ?></button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-head">
                <div class="card-title"><?php echo e(__('كيف تُحسب الأرقام؟')); ?></div>
            </div>
            <div class="card-body">
                <ul class="small muted" style="padding-inline-start:18px;line-height:2;margin:0">
                    <li><strong><?php echo e(__('إجمالي المصروف')); ?></strong> = <?php echo e(__('مجموع «القيمة النهائية» لكل الإعلانات.')); ?></li>
                    <li><strong><?php echo e(__('القيمة بالدينار')); ?></strong> = <?php echo e(__('القيمة النهائية × سعر الصرف المثبّت في الإعلان.')); ?></li>
                    <li><strong><?php echo e(__('إجمالي المدفوع')); ?></strong> = <?php echo e(__('مجموع الدفعات، مع تحويل دفعات الدولار إلى الدينار بسعر صرف كل دفعة.')); ?></li>
                    <li><strong><?php echo e(__('المتبقي بالدولار')); ?></strong> = <?php echo e(__('المصروف − المدفوع.')); ?></li>
                    <li><strong><?php echo e(__('المتبقي بالدينار')); ?></strong> = <?php echo e(__('مصروف الإعلانات بالدينار − الدفعات بالدينار.')); ?></li>
                    <li><strong><?php echo e(__('الخزائن')); ?></strong> = <?php echo e(__('تجمع الدفعات حسب وسيلة الدفع (مصرف / كاش) وتظهر رصيد كل خزينة بالدينار.')); ?></li>
                </ul>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u248377748/domains/famous-olivedrab-cobra-62.hostingersite.com/public_html/resources/views/settings/edit.blade.php ENDPATH**/ ?>