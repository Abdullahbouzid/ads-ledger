<?php $__env->startSection('title', 'الإعلانات'); ?>
<?php $__env->startSection('subtitle', 'كل الإعلانات الممولة في مكان واحد'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-head">
        <div>
            <div class="page-title">الإعلانات</div>
            <div class="page-sub"><?php echo e(num($entries->total())); ?> إعلان في النتائج الحالية</div>
        </div>
        <div class="actions">
            <a class="btn btn-ghost" href="<?php echo e(route('export.entries', request()->only('brand', 'from', 'to', 'q'))); ?>">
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
<?php endif; ?> تصدير CSV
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
<?php endif; ?> إعلان جديد</a>
        </div>
    </div>

    <div class="stats">
        <div class="stat">
            <div class="stat-label">إجمالي المصروف</div>
            <div class="stat-value"><?php echo e(usd($totals->spent)); ?></div>
            <div class="stat-hint"><?php echo e(num($totals->entries)); ?> إعلان</div>
        </div>
        <div class="stat tone-amber">
            <div class="stat-label">الميزانية المخصصة</div>
            <div class="stat-value"><?php echo e(usd($totals->budget)); ?></div>
            <div class="stat-hint">الفرق: <?php echo e(signed_usd($totals->budgetLeft())); ?></div>
        </div>
        <div class="stat tone-green">
            <div class="stat-label">المدفوع</div>
            <div class="stat-value"><?php echo e(usd($totals->paid())); ?></div>
            <div class="stat-hint">سعر الصرف <?php echo e(num($totals->rate)); ?> د.ع</div>
        </div>
        <div class="stat <?php echo e($totals->isSettled() ? 'tone-green' : 'tone-red'); ?>">
            <div class="stat-label">المتبقي</div>
            <div class="stat-value"><?php echo e(usd($totals->remainingUsd())); ?></div>
            <div class="stat-hint"><?php echo e(iqd($totals->remainingIqd())); ?></div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="GET" action="<?php echo e(route('entries.index')); ?>" class="filter-bar">
                <div class="field">
                    <label class="label" for="brand">الصفحة</label>
                    <select class="select" id="brand" name="brand">
                        <option value="">كل الصفحات</option>
                        <?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($brand->id); ?>" <?php if((int) $filters['brand'] === $brand->id): echo 'selected'; endif; ?>>
                                <?php echo e($brand->name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="field">
                    <label class="label" for="from">من تاريخ</label>
                    <input class="input num" type="date" id="from" name="from" value="<?php echo e($filters['from']); ?>">
                </div>
                <div class="field">
                    <label class="label" for="to">إلى تاريخ</label>
                    <input class="input num" type="date" id="to" name="to" value="<?php echo e($filters['to']); ?>">
                </div>
                <div class="field" style="flex:1;min-width:200px">
                    <label class="label" for="q">بحث</label>
                    <input class="input" type="search" id="q" name="q" value="<?php echo e($filters['q']); ?>"
                           placeholder="وصف الإعلان أو الرابط أو ملاحظة">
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
<?php endif; ?> تصفية</button>
                <?php if(array_filter($filters)): ?>
                    <a class="btn btn-ghost" href="<?php echo e(route('entries.index')); ?>">إعادة تعيين</a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <div class="card mt-2">
        <div class="card-body tight">
            <?php if($entries->isEmpty()): ?>
                <div class="empty">
                    <strong>لا نتائج</strong>
                    جرّب تغيير الفلاتر أو أضف إعلاناً جديداً.
                </div>
            <?php else: ?>
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>الصفحة</th>
                                <th>الفترة</th>
                                <th>الإعلان</th>
                                <th>القيمة</th>
                                <th>القيمة النهائية</th>
                                <th>ملاحظات</th>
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
                                              onsubmit="return confirm('حذف هذا الإعلان؟')">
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