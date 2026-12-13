<?php $__env->startSection('title', __('الإعلانات')); ?>
<?php $__env->startSection('subtitle', __('كل الإعلانات الممولة في مكان واحد')); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-head">
        <div>
            <div class="page-title"><?php echo e(__('الإعلانات')); ?></div>
            <div class="page-sub"><?php echo e(__(':count إعلان في النتائج الحالية', ['count' => num($entries->total())])); ?></div>
        </div>
        <div class="actions">
            <a class="btn btn-ghost" href="<?php echo e(route('export.entries', request()->only('brand', 'from', 'to', 'q', 'status'))); ?>">
                <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'download']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'download']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> <?php echo e(__('تصدير CSV')); ?>

            </a>
            <a class="btn btn-primary" href="<?php echo e(route('entries.create')); ?>"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> <?php echo e(__('إعلان جديد')); ?></a>
        </div>
    </div>

    <div class="stats">
        <div class="stat">
            <div class="stat-label"><?php echo e(__('إجمالي المصروف')); ?></div>
            <div class="stat-value"><?php echo e(usd($totals->spent)); ?></div>
            <div class="stat-hint"><?php echo e(lyd($totals->spentLyd)); ?> · <?php echo e(__(':count إعلان', ['count' => num($totals->entries)])); ?></div>
        </div>
        <div class="stat tone-amber">
            <div class="stat-label"><?php echo e(__('الميزانية المخصصة')); ?></div>
            <div class="stat-value"><?php echo e(usd($totals->budget)); ?></div>
            <div class="stat-hint"><?php echo e(__('الفرق')); ?>: <?php echo e(signed_usd($totals->budgetLeft())); ?></div>
        </div>
        <div class="stat tone-green">
            <div class="stat-label"><?php echo e(__('المدفوع')); ?></div>
            <div class="stat-value"><?php echo e(usd($totals->paid())); ?></div>
            <div class="stat-hint"><?php echo e(__('سعر الصرف')); ?> <?php echo e(rate_label($totals->rate)); ?></div>
        </div>
        <div class="stat <?php echo e($totals->isSettled() ? 'tone-green' : 'tone-red'); ?>">
            <div class="stat-label"><?php echo e(__('المتبقي')); ?></div>
            <div class="stat-value"><?php echo e(usd($totals->remainingUsd())); ?></div>
            <div class="stat-hint"><?php echo e(lyd($totals->remainingLyd())); ?></div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="GET" action="<?php echo e(route('entries.index')); ?>" class="filter-bar">
                <div class="field">
                    <label class="label" for="brand"><?php echo e(__('الصفحة')); ?></label>
                    <select class="select" id="brand" name="brand">
                        <option value=""><?php echo e(__('كل الصفحات')); ?></option>
                        <?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($brand->id); ?>" <?php if((int) $filters['brand'] === $brand->id): echo 'selected'; endif; ?>>
                                <?php echo e($brand->name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="field">
                    <label class="label" for="status"><?php echo e(__('الحالة')); ?></label>
                    <select class="select" id="status" name="status">
                        <option value=""><?php echo e(__('كل الحالات')); ?></option>
                        <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($value); ?>" <?php if($filters['status'] === $value): echo 'selected'; endif; ?>><?php echo e(__($label)); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="field">
                    <label class="label" for="from"><?php echo e(__('من تاريخ')); ?></label>
                    <input class="input num" type="date" id="from" name="from" value="<?php echo e($filters['from']); ?>">
                </div>
                <div class="field">
                    <label class="label" for="to"><?php echo e(__('إلى تاريخ')); ?></label>
                    <input class="input num" type="date" id="to" name="to" value="<?php echo e($filters['to']); ?>">
                </div>
                <div class="field" style="flex:1;min-width:200px">
                    <label class="label" for="q"><?php echo e(__('بحث')); ?></label>
                    <input class="input" type="search" id="q" name="q" value="<?php echo e($filters['q']); ?>"
                           placeholder="<?php echo e(__('وصف الإعلان أو الرابط أو ملاحظة')); ?>">
                </div>
                <button class="btn btn-primary" type="submit"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'filter']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'filter']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> <?php echo e(__('تصفية')); ?></button>
                <?php if(array_filter($filters)): ?>
                    <a class="btn btn-ghost" href="<?php echo e(route('entries.index')); ?>"><?php echo e(__('إعادة تعيين')); ?></a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <div class="card mt-2">
        <div class="card-body tight">
            <?php if($entries->isEmpty()): ?>
                <div class="empty">
                    <strong><?php echo e(__('لا نتائج')); ?></strong>
                    <?php echo e(__('جرّب تغيير الفلاتر أو أضف إعلاناً جديداً.')); ?>

                </div>
            <?php else: ?>
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th><?php echo e(__('الصفحة')); ?></th>
                                <th><?php echo e(__('الفترة')); ?></th>
                                <th><?php echo e(__('الإعلان')); ?></th>
                                <th><?php echo e(__('القيمة')); ?></th>
                                <th><?php echo e(__('القيمة النهائية')); ?></th>
                                <th class="col-rate"><?php echo e(__('سعر الصرف')); ?></th>
                                <th><?php echo e(__('القيمة بالدينار')); ?></th>
                                <th><?php echo e(__('الحالة')); ?></th>
                                <th><?php echo e(__('ملاحظات')); ?></th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $entries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $entry): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td class="row-num"><?php echo e($entries->firstItem() + $loop->index); ?></td>
                                    <td>
                                        <span class="badge"
                                              style="background: <?php echo e($entry->brand->color); ?>1a; color: <?php echo e($entry->brand->color); ?>">
                                            <?php echo e($entry->brand->name); ?>

                                        </span>
                                    </td>
                                    <td class="nowrap muted"><?php echo e($entry->period_label); ?></td>
                                    <td>
                                        <?php if($entry->url): ?>
                                            <a href="<?php echo e($entry->url); ?>" target="_blank" rel="noopener"><?php echo e($entry->label); ?></a>
                                        <?php else: ?>
                                            <?php echo e($entry->label); ?>

                                        <?php endif; ?>
                                    </td>
                                    <td class="money"><?php echo e(usd($entry->budget)); ?></td>
                                    <td class="money"><?php echo e(usd($entry->spent)); ?></td>
                                    <td class="num muted col-rate"><?php echo e(rate_label($entry->rate())); ?></td>
                                    <td class="money"><?php echo e(lyd($entry->spentLyd())); ?></td>
                                    <td><span class="badge <?php echo e($entry->status_tone); ?>"><?php echo e($entry->status_label); ?></span></td>
                                    <td class="muted small"><?php echo e($entry->note); ?></td>
                                    <td class="actions">
                                        <a class="btn btn-icon" href="<?php echo e(route('entries.edit', $entry)); ?>">
                                            <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?>
                                        </a>
                                        <form method="POST" action="<?php echo e(route('entries.destroy', $entry)); ?>"
                                              onsubmit="return confirm('<?php echo e(__('حذف هذا الإعلان؟')); ?>')">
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
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
        <?php if($entries->hasPages()): ?>
            <div class="card-foot"><?php echo e($entries->links()); ?></div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u248377748/domains/famous-olivedrab-cobra-62.hostingersite.com/public_html/resources/views/entries/index.blade.php ENDPATH**/ ?>