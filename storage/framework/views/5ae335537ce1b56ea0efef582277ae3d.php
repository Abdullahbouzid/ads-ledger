<?php $__env->startSection('title', __('إعلان جديد')); ?>
<?php $__env->startSection('subtitle', __('تسجيل إعلان ممول جديد')); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-head">
        <div>
            <div class="page-title"><?php echo e(__('إعلان جديد')); ?></div>
            <div class="page-sub"><?php echo e(__('سجّل المبلغ المخصص والمبلغ النهائي المصروف والفترة وسعر الصرف')); ?></div>
        </div>
        <div class="actions">
            <a class="btn btn-ghost" href="<?php echo e(route('entries.index')); ?>"><?php echo e(__('رجوع')); ?></a>
        </div>
    </div>

    <div class="card" style="max-width:980px">
        <div class="card-body">
            <?php echo $__env->make('entries._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u248377748/domains/famous-olivedrab-cobra-62.hostingersite.com/public_html/resources/views/entries/create.blade.php ENDPATH**/ ?>