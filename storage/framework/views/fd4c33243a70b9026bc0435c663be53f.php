<?php if($paginator->hasPages()): ?>
    <nav class="pagination">
        <?php if($paginator->onFirstPage()): ?>
            <span class="disabled"><span class="page-link"><?php echo e(__('السابق')); ?></span></span>
        <?php else: ?>
            <a class="page-link" href="<?php echo e($paginator->previousPageUrl()); ?>" rel="prev"><?php echo e(__('السابق')); ?></a>
        <?php endif; ?>

        <?php $__currentLoopData = $elements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if(is_string($element)): ?>
                <span class="disabled"><span class="page-link"><?php echo e($element); ?></span></span>
            <?php endif; ?>

            <?php if(is_array($element)): ?>
                <?php $__currentLoopData = $element; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($page == $paginator->currentPage()): ?>
                        <span class="active"><span class="page-link"><?php echo e($page); ?></span></span>
                    <?php else: ?>
                        <a class="page-link" href="<?php echo e($url); ?>"><?php echo e($page); ?></a>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <?php if($paginator->hasMorePages()): ?>
            <a class="page-link" href="<?php echo e($paginator->nextPageUrl()); ?>" rel="next"><?php echo e(__('التالي')); ?></a>
        <?php else: ?>
            <span class="disabled"><span class="page-link"><?php echo e(__('التالي')); ?></span></span>
        <?php endif; ?>

        <span class="info">
            <?php echo e(__('عرض :from–:to من :total', ['from' => $paginator->firstItem(), 'to' => $paginator->lastItem(), 'total' => $paginator->total()])); ?>

        </span>
    </nav>
<?php endif; ?>
<?php /**PATH /home/u248377748/domains/famous-olivedrab-cobra-62.hostingersite.com/public_html/resources/views/pagination/app.blade.php ENDPATH**/ ?>