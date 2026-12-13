<?php $__env->startSection('title', __('تعديل الإعلان')); ?>
<?php $__env->startSection('subtitle', $entry->label); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-head">
        <div>
            <div class="page-title"><?php echo e(__('تعديل الإعلان')); ?></div>
            <div class="page-sub"><?php echo e($entry->brand?->name); ?> · <?php echo e($entry->period_label); ?></div>
        </div>
        <div class="actions">
            <a class="btn btn-ghost" href="<?php echo e(route('brands.show', $entry->brand_id)); ?>"><?php echo e(__('رجوع')); ?></a>
        </div>
    </div>

    <div class="card" style="max-width:980px">
        <div class="card-body">
            <?php echo $__env->make('entries._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u248377748/domains/famous-olivedrab-cobra-62.hostingersite.com/public_html/resources/views/entries/edit.blade.php ENDPATH**/ ?>