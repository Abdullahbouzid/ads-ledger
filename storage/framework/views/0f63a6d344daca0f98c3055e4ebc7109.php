<?php $__env->startSection('title', __('لوحة المتابعة')); ?>
<?php $__env->startSection('subtitle', __('نظرة شاملة على مصاريف الإعلانات والدفعات والمبالغ المتبقية')); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-head">
        <div>
            <div class="page-title"><?php echo e(__('نظرة عامة')); ?></div>
            <div class="page-sub">
                <?php echo e($from || $to
                    ? __('الفترة: :from — :to', ['from' => $from ?: __('البداية'), 'to' => $to ?: __('الآن')])
                    : __('كل الفترات')); ?>

            </div>
        </div>

        <div class="actions">
            <form method="GET" action="<?php echo e(route('dashboard')); ?>" class="filter-bar">
                <div class="field">
                    <label class="label" for="from"><?php echo e(__('من تاريخ')); ?></label>
                    <input class="input num" type="date" id="from" name="from" value="<?php echo e($from); ?>">
                </div>
                <div class="field">
                    <label class="label" for="to"><?php echo e(__('إلى تاريخ')); ?></label>
                    <input class="input num" type="date" id="to" name="to" value="<?php echo e($to); ?>">
                </div>
                <button class="btn btn-ghost" type="submit"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> <?php echo e(__('تطبيق')); ?></button>
                <?php if($from || $to): ?>
                    <a class="btn btn-ghost" href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('إلغاء')); ?></a>
                <?php endif; ?>
            </form>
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
            <div class="stat-icon"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'chart']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'chart']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></div>
            <div class="stat-label"><?php echo e(__('إجمالي المصروف')); ?></div>
            <div class="stat-value"><?php echo e(usd($totals->spent)); ?></div>
            <div class="stat-hint"><?php echo e(lyd($totals->spentLyd)); ?> · <?php echo e(__(':count إعلان مسجّل', ['count' => num($totals->entries)])); ?></div>
        </div>

        <div class="stat tone-green">
            <div class="stat-icon"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'wallet']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'wallet']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></div>
            <div class="stat-label"><?php echo e(__('إجمالي المدفوعات')); ?></div>
            <div class="stat-value"><?php echo e(usd($totals->paid())); ?></div>
            <div class="stat-hint"><?php echo e(lyd($totals->paidInLyd())); ?> · <?php echo e(__('سعر الصرف :rate', ['rate' => rate_label($totals->rate)])); ?></div>
        </div>

        <div class="stat <?php echo e($totals->isSettled() ? 'tone-green' : 'tone-red'); ?>">
            <div class="stat-icon"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'coins']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'coins']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></div>
            <div class="stat-label"><?php echo e(__('المبلغ المتبقي')); ?></div>
            <div class="stat-value"><?php echo e(usd($totals->remainingUsd())); ?></div>
            <div class="stat-hint"><?php echo e(lyd($totals->remainingLyd())); ?></div>
        </div>

        <div class="stat tone-amber">
            <div class="stat-icon"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'layers']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'layers']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></div>
            <div class="stat-label"><?php echo e(__('الميزانية المخصصة')); ?></div>
            <div class="stat-value"><?php echo e(usd($totals->budget)); ?></div>
            <div class="bar mt-1">
                <div class="bar-fill <?php echo e($totals->utilization() > 100 ? 'red' : ''); ?>"
                     style="width: <?php echo e(min(100, $totals->utilization())); ?>%"></div>
            </div>
            <div class="stat-hint"><?php echo e(__('تم استهلاك :value%', ['value' => num($totals->utilization(), 1)])); ?></div>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <div>
                <div class="card-title"><?php echo e(__('لوحة الصفحات')); ?></div>
                <div class="card-sub"><?php echo e(__('مصاريف كل صفحة كما في كشف الإعلانات')); ?></div>
            </div>
            <div class="actions">
                <a class="btn btn-ghost btn-sm" href="<?php echo e(route('export.entries', ['from' => $from, 'to' => $to])); ?>">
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
                <button class="btn btn-ghost btn-sm" onclick="window.print()">
                    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'print']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'print']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> <?php echo e(__('طباعة')); ?>

                </button>
            </div>
        </div>
        <div class="card-body">
            <?php if($brands->isEmpty()): ?>
                <div class="empty">
                    <strong><?php echo e(__('لا توجد صفحات بعد')); ?></strong>
                    <?php echo e(__('أضف صفحة أولاً من قسم الصفحات ثم ابدأ بتسجيل الإعلانات.')); ?>

                </div>
            <?php else: ?>
                <div class="board">
                    <?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php ($t = $byBrand->get($brand->id) ?? \App\Support\Totals::empty($totals->rate)); ?>
                        <div class="board-col">
                            <div class="board-head" style="background: <?php echo e($brand->color); ?>">
                                <div class="name"><?php echo e($brand->name); ?></div>
                                <div class="sum"><?php echo e(__(':count إعلان', ['count' => num($t->entries)])); ?> · <?php echo e(usd($t->spent)); ?></div>
                                <a class="open" href="<?php echo e(route('brands.show', $brand)); ?>"><?php echo e(__('فتح')); ?></a>
                            </div>

                            <div class="board-body">
                                <?php $__empty_1 = true; $__currentLoopData = $brand->entries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $entry): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <div class="board-row">
                                        <div class="what" title="<?php echo e($entry->label); ?>">
                                            <span class="dot <?php echo e($entry->status_tone); ?>"></span><?php echo e($entry->label); ?>

                                        </div>
                                        <div class="val"><?php echo e(usd($entry->spent)); ?></div>
                                        <div class="when"><?php echo e($entry->period_label); ?></div>
                                        <div class="val"><small><?php echo e(lyd($entry->spentLyd())); ?></small></div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <div class="empty small"><?php echo e(__('لا إعلانات في هذه الفترة')); ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="board-foot">
                                <div class="line"><span><?php echo e(__('الميزانية')); ?></span><strong><?php echo e(usd($t->budget)); ?></strong></div>
                                <div class="line"><span><?php echo e(__('المدفوع')); ?></span><strong><?php echo e(usd($t->paid())); ?></strong></div>
                                <div class="line total">
                                    <span><?php echo e(__('المتبقي')); ?></span>
                                    <strong class="<?php echo e($t->remainingUsd() > 0 ? 'negative' : 'positive'); ?>">
                                        <?php echo e(usd($t->remainingUsd())); ?>

                                    </strong>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="split mt-2">
        <div class="card">
            <div class="card-head">
                <div>
                    <div class="card-title"><?php echo e(__('المصروف الشهري')); ?></div>
                    <div class="card-sub"><?php echo e(__('آخر 6 أشهر حسب تاريخ بداية الإعلان')); ?></div>
                </div>
            </div>
            <div class="card-body">
                <?php ($max = max(array_column($chart, 'total')) ?: 1); ?>
                <div class="chart">
                    <?php $__currentLoopData = $chart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $point): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="chart-col">
                            <div class="chart-bar" style="height: <?php echo e(max(4, round($point['total'] / $max * 100))); ?>%">
                                <span><?php echo e(num($point['total'])); ?>$</span>
                            </div>
                            <div class="chart-label"><?php echo e($point['short']); ?></div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-head">
                <div class="card-title"><?php echo e(__('ملخص الصفحات')); ?></div>
            </div>
            <div class="card-body tight">
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th><?php echo e(__('الصفحة')); ?></th>
                                <th><?php echo e(__('المصروف')); ?></th>
                                <th><?php echo e(__('المدفوع')); ?></th>
                                <th><?php echo e(__('المتبقي')); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php ($t = $byBrand->get($brand->id) ?? \App\Support\Totals::empty($totals->rate)); ?>
                                <tr>
                                    <td>
                                        <span class="badge" style="background: <?php echo e($brand->color); ?>1a; color: <?php echo e($brand->color); ?>">
                                            <?php echo e($brand->name); ?>

                                        </span>
                                    </td>
                                    <td class="money"><?php echo e(usd($t->spent)); ?></td>
                                    <td class="money"><?php echo e(usd($t->paid())); ?></td>
                                    <td class="money <?php echo e($t->remainingUsd() > 0 ? 'negative' : 'positive'); ?>">
                                        <?php echo e(usd($t->remainingUsd())); ?>

                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td><?php echo e(__('الإجمالي')); ?></td>
                                <td class="money"><?php echo e(usd($totals->spent)); ?></td>
                                <td class="money"><?php echo e(usd($totals->paid())); ?></td>
                                <td class="money"><?php echo e(usd($totals->remainingUsd())); ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="card-foot small muted">
                <?php echo e(__('المتبقي بالدينار')); ?>: <strong class="ltr"><?php echo e(lyd($totals->remainingLyd())); ?></strong>
            </div>
        </div>
    </div>

    <div class="split mt-2">
        <div class="card">
            <div class="card-head">
                <div>
                    <div class="card-title"><?php echo e(__('الخزائن')); ?></div>
                    <div class="card-sub"><?php echo e(__('الدفعات المستلمة موزعة على وسائل الدفع')); ?></div>
                </div>
                <div class="actions">
                    <a class="btn btn-ghost btn-sm" href="<?php echo e(route('treasuries.index')); ?>"><?php echo e(__('إدارة الخزائن')); ?></a>
                </div>
            </div>
            <div class="card-body">
                <div class="grid-2">
                    <?php $__currentLoopData = $treasuries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="treasury-tile">
                            <div class="tt-head">
                                <span class="tt-icon"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => $row['treasury']->icon]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($row['treasury']->icon)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></span>
                                <div>
                                    <div class="tt-name"><?php echo e($row['treasury']->name); ?></div>
                                    <div class="tt-meta"><?php echo e($row['treasury']->type_label); ?> · <?php echo e(__(':count دفعة', ['count' => num($row['payments'])])); ?></div>
                                </div>
                            </div>
                            <div class="tt-value"><?php echo e(lyd($row['balance'])); ?></div>
                            <div class="tt-sub"><?php echo e(usd($row['usd'])); ?> <?php echo e(__('مُحصّلة')); ?></div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-head">
                <div>
                    <div class="card-title"><?php echo e(__('أحدث الدفعات')); ?></div>
                    <div class="card-sub"><?php echo e(__('آخر 5 دفعات مستلمة')); ?></div>
                </div>
                <div class="actions">
                    <a class="btn btn-ghost btn-sm" href="<?php echo e(route('payments.index')); ?>"><?php echo e(__('كل الدفعات')); ?></a>
                    <a class="btn btn-primary btn-sm" href="<?php echo e(route('payments.create')); ?>"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> <?php echo e(__('دفعة')); ?></a>
                </div>
            </div>
            <div class="card-body tight">
                <?php if($recentPayments->isEmpty()): ?>
                    <div class="empty"><strong><?php echo e(__('لا دفعات مسجلة')); ?></strong> <?php echo e(__('أضف دفعة أولى للعميل لتظهر هنا.')); ?></div>
                <?php else: ?>
                    <div class="table-wrap">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th><?php echo e(__('الدفعة')); ?></th>
                                    <th><?php echo e(__('الصفحة')); ?></th>
                                    <th><?php echo e(__('المبلغ')); ?></th>
                                    <th><?php echo e(__('الخزينة')); ?></th>
                                    <th><?php echo e(__('التاريخ')); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $recentPayments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td><span class="badge badge-blue"><?php echo e($payment->label); ?></span></td>
                                        <td><?php echo e($payment->brand?->name ?? __('الحساب العام')); ?></td>
                                        <td class="money">
                                            <?php echo e($payment->currency === 'LYD' ? lyd($payment->amount) : usd($payment->amount)); ?>

                                        </td>
                                        <td class="muted small"><?php echo e($payment->treasury?->name ?? '—'); ?></td>
                                        <td class="muted nowrap"><?php echo e($payment->paid_at?->format('d/m/Y')); ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u248377748/domains/famous-olivedrab-cobra-62.hostingersite.com/public_html/resources/views/dashboard.blade.php ENDPATH**/ ?>