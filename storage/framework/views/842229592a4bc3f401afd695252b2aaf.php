<?php ($editing = $entry->exists); ?>
<?php ($rate = old('exchange_rate', $entry->exchange_rate ?? $defaultRate)); ?>

<form method="POST" action="<?php echo e($editing ? route('entries.update', $entry) : route('entries.store')); ?>" id="entry-form">
    <?php echo csrf_field(); ?>
    <?php if($editing): ?>
        <?php echo method_field('PUT'); ?>
    <?php endif; ?>

    <div class="form-grid">
        <div class="field">
            <label class="label" for="brand_id"><?php echo e(__('الصفحة')); ?></label>
            <select class="select" id="brand_id" name="brand_id" required>
                <option value=""><?php echo e(__('اختر الصفحة')); ?></option>
                <?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($brand->id); ?>" <?php if((int) old('brand_id', $entry->brand_id) === $brand->id): echo 'selected'; endif; ?>>
                        <?php echo e($brand->name); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <?php $__errorArgs = ['brand_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="field">
            <label class="label" for="status"><?php echo e(__('حالة الإعلان')); ?></label>
            <select class="select" id="status" name="status" required>
                <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($value); ?>" <?php if(old('status', $entry->status ?? 'active') === $value): echo 'selected'; endif; ?>>
                        <?php echo e(__($label)); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="field">
            <label class="label" for="title"><?php echo e(__('وصف الإعلان')); ?></label>
            <input class="input" id="title" name="title" maxlength="191"
                   value="<?php echo e(old('title', $entry->title)); ?>" placeholder="<?php echo e(__('اعلان ممول للصفحة')); ?>">
            <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="field">
            <label class="label" for="url"><?php echo e(__('رابط الإعلان')); ?></label>
            <input class="input ltr" id="url" name="url" maxlength="500"
                   value="<?php echo e(old('url', $entry->url)); ?>" placeholder="facebook.com/reel/123456">
            <div class="help"><?php echo e(__('يمكنك لصق الرابط بدون https:// وسيتم إضافتها تلقائياً.')); ?></div>
            <?php $__errorArgs = ['url'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="field">
            <label class="label" for="budget"><?php echo e(__('القيمة (المبلغ المخصص)')); ?></label>
            <input class="input num" id="budget" name="budget" type="number" step="0.01" min="0"
                   value="<?php echo e(old('budget', $entry->budget)); ?>" required>
            <?php $__errorArgs = ['budget'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="field">
            <label class="label" for="spent"><?php echo e(__('القيمة النهائية (المصروف الفعلي)')); ?></label>
            <input class="input num" id="spent" name="spent" type="number" step="0.01" min="0"
                   value="<?php echo e(old('spent', $entry->spent)); ?>" required>
            <?php $__errorArgs = ['spent'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="field">
            <label class="label" for="exchange_rate"><?php echo e(__('سعر الصرف (د.ل لكل دولار)')); ?></label>
            <input class="input num" id="exchange_rate" name="exchange_rate" type="number" step="0.0001" min="0.0001"
                   value="<?php echo e($rate); ?>" required>
            <div class="help"><?php echo e(__('السعر المثبّت لهذا الإعلان — يُضرب في القيمة النهائية')); ?></div>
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
            <label class="label" for="spent_lyd_preview"><?php echo e(__('القيمة النهائية بالدينار')); ?></label>
            <div class="input num preview-value" id="spent_lyd_preview">0.00 <?php echo e(__('د.ل')); ?></div>
            <div class="help"><?php echo e(__('القيمة النهائية × سعر الصرف')); ?></div>
        </div>

        <div class="field">
            <label class="label" for="period_from"><?php echo e(__('تاريخ البداية')); ?></label>
            <input class="input num" id="period_from" name="period_from" type="date"
                   value="<?php echo e(old('period_from', $entry->period_from?->toDateString())); ?>">
            <?php $__errorArgs = ['period_from'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="field">
            <label class="label" for="period_to"><?php echo e(__('تاريخ النهاية')); ?></label>
            <input class="input num" id="period_to" name="period_to" type="date"
                   value="<?php echo e(old('period_to', $entry->period_to?->toDateString())); ?>">
            <?php $__errorArgs = ['period_to'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="field full">
            <label class="label" for="note"><?php echo e(__('ملاحظات')); ?></label>
            <textarea class="textarea" id="note" name="note" maxlength="2000"><?php echo e(old('note', $entry->note)); ?></textarea>
            <?php $__errorArgs = ['note'];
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
        <a class="btn btn-ghost" href="<?php echo e($editing ? route('brands.show', $entry->brand_id) : route('entries.index')); ?>">
            <?php echo e(__('إلغاء')); ?>

        </a>
        <button class="btn btn-primary" type="submit">
            <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> <?php echo e($editing ? __('حفظ التعديلات') : __('إضافة الإعلان')); ?>

        </button>
    </div>
</form>

<script>
    (function () {
        var spent = document.getElementById('spent');
        var rate = document.getElementById('exchange_rate');
        var out = document.getElementById('spent_lyd_preview');
        var symbol = <?php echo json_encode(__('د.ل'), 15, 512) ?>;

        function refresh() {
            var value = (parseFloat(spent.value) || 0) * (parseFloat(rate.value) || 0);
            out.textContent = value.toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }) + ' ' + symbol;
        }

        spent.addEventListener('input', refresh);
        rate.addEventListener('input', refresh);
        refresh();
    })();
</script>
<?php /**PATH /home/u248377748/domains/famous-olivedrab-cobra-62.hostingersite.com/public_html/resources/views/entries/_form.blade.php ENDPATH**/ ?>