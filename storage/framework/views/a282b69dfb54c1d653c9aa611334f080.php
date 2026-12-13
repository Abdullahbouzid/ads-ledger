<?php ($editing = $treasury->exists); ?>

<form method="POST" action="<?php echo e($editing ? route('treasuries.update', $treasury) : route('treasuries.store')); ?>">
    <?php echo csrf_field(); ?>
    <?php if($editing): ?>
        <?php echo method_field('PUT'); ?>
    <?php endif; ?>

    <div class="form-grid">
        <div class="field">
            <label class="label" for="name"><?php echo e(__('اسم الخزينة')); ?></label>
            <input class="input" id="name" name="name" value="<?php echo e(old('name', $treasury->name)); ?>"
                   required maxlength="100" placeholder="<?php echo e(__('خزينة المصرف')); ?>">
            <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="field">
            <label class="label" for="type"><?php echo e(__('النوع')); ?></label>
            <select class="select" id="type" name="type" required>
                <option value="bank" <?php if(old('type', $treasury->type) === 'bank'): echo 'selected'; endif; ?>><?php echo e(__('مصرف')); ?></option>
                <option value="cash" <?php if(old('type', $treasury->type) === 'cash'): echo 'selected'; endif; ?>><?php echo e(__('كاش')); ?></option>
            </select>
            <?php $__errorArgs = ['type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="field">
            <label class="label" for="opening_balance"><?php echo e(__('الرصيد الافتتاحي (د.ل)')); ?></label>
            <input class="input num" id="opening_balance" name="opening_balance" type="number" step="0.01" min="0"
                   value="<?php echo e(old('opening_balance', $treasury->opening_balance ?? 0)); ?>">
            <?php $__errorArgs = ['opening_balance'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="field">
            <label class="label" for="sort_order"><?php echo e(__('ترتيب العرض')); ?></label>
            <input class="input num" id="sort_order" name="sort_order" type="number" min="0" max="9999"
                   value="<?php echo e(old('sort_order', $treasury->sort_order ?? 0)); ?>">
            <?php $__errorArgs = ['sort_order'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="field">
            <label class="label"><?php echo e(__('الحالة')); ?></label>
            <label class="input" style="display:flex;align-items:center;gap:8px;cursor:pointer">
                <input type="checkbox" name="is_active" value="1"
                       <?php if(old('is_active', $treasury->is_active ?? true)): echo 'checked'; endif; ?>>
                <span class="small"><?php echo e(__('خزينة نشطة')); ?></span>
            </label>
        </div>

        <div class="field full">
            <label class="label" for="notes"><?php echo e(__('ملاحظات')); ?></label>
            <textarea class="textarea" id="notes" name="notes" maxlength="2000"><?php echo e(old('notes', $treasury->notes)); ?></textarea>
            <?php $__errorArgs = ['notes'];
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
        <a class="btn btn-ghost" href="<?php echo e(route('treasuries.index')); ?>"><?php echo e(__('إلغاء')); ?></a>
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
<?php endif; ?> <?php echo e($editing ? __('حفظ التعديلات') : __('إضافة الخزينة')); ?>

        </button>
    </div>
</form>
<?php /**PATH /home/u248377748/domains/famous-olivedrab-cobra-62.hostingersite.com/public_html/resources/views/treasuries/_form.blade.php ENDPATH**/ ?>