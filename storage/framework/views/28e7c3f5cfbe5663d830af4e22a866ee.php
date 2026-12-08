<?php $__env->startSection('title', 'الإعدادات'); ?>
<?php $__env->startSection('subtitle', 'بيانات الشركة وسعر الصرف'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-head">
        <div>
            <div class="page-title">الإعدادات</div>
            <div class="page-sub">تُستخدم هذه القيم في كل الحسابات والتقارير</div>
        </div>
    </div>

    <div class="split">
        <div class="card">
            <div class="card-head">
                <div class="card-title">الإعدادات العامة</div>
            </div>
            <div class="card-body">
                <form method="POST" action="<?php echo e(route('settings.update')); ?>">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>

                    <div class="form-grid">
                        <div class="field full">
                            <label class="label" for="company_name">اسم الشركة / الوكالة</label>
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
                            <label class="label" for="exchange_rate">سعر صرف الدولار بالدينار</label>
                            <input class="input num" id="exchange_rate" name="exchange_rate" type="number"
                                   min="1" max="1000000" required value="<?php echo e(old('exchange_rate', $exchangeRate)); ?>">
                            <div class="help">مثال: 1320 يعني 1$ = 1,320 د.ع</div>
                            <?php $__errorArgs = ['exchange_rate'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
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
<?php endif; ?> حفظ الإعدادات</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-head">
                <div class="card-title">كيف تُحسب الأرقام؟</div>
            </div>
            <div class="card-body">
                <ul class="small muted" style="padding-inline-start:18px;line-height:2;margin:0">
                    <li><strong>إجمالي المصروف</strong> = مجموع «القيمة النهائية» لكل الإعلانات.</li>
                    <li><strong>إجمالي المدفوع</strong> = مجموع الدفعات، مع تحويل دفعات الدينار إلى الدولار.</li>
                    <li><strong>المتبقي بالدولار</strong> = المصروف − المدفوع.</li>
                    <li><strong>المتبقي بالدينار</strong> = المتبقي بالدولار × سعر الصرف.</li>
                    <li>القيمة الموجبة للمتبقي تعني مبلغاً مستحقاً على العميل.</li>
                </ul>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u248377748/domains/famous-olivedrab-cobra-62.hostingersite.com/public_html/resources/views/settings/edit.blade.php ENDPATH**/ ?>