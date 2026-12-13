<?php $__env->startSection('title', __('التقارير')); ?>
<?php $__env->startSection('subtitle', __('تقرير شهري وتقرير لكل صفحة على حدة')); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-head">
        <div>
            <div class="page-title"><?php echo e(__('التقرير الشهري :year', ['year' => $year])); ?></div>
            <div class="page-sub"><?php echo e(__('إجمالي المصروف لكل صفحة في كل شهر')); ?></div>
        </div>
        <div class="actions no-print">
            <button class="btn btn-ghost" onclick="window.print()"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> <?php echo e(__('طباعة')); ?></button>
        </div>
    </div>

    <div class="card no-print">
        <div class="card-body">
            <form method="GET" action="<?php echo e(route('reports.index')); ?>" class="filter-bar">
                <div class="field">
                    <label class="label" for="year"><?php echo e(__('السنة')); ?></label>
                    <select class="select" id="year" name="year">
                        <?php $__currentLoopData = range(now()->year + 1, now()->year - 3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($option); ?>" <?php if($option === $year): echo 'selected'; endif; ?>><?php echo e($option); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="field" style="min-width:220px">
                    <label class="label" for="brand"><?php echo e(__('الصفحة')); ?></label>
                    <select class="select" id="brand" name="brand">
                        <option value=""><?php echo e(__('كل الصفحات')); ?></option>
                        <?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($option->id); ?>" <?php if($filters['brand'] === $option->id): echo 'selected'; endif; ?>>
                                <?php echo e($option->name); ?>

                            </option>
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
<?php endif; ?> <?php echo e(__('تطبيق')); ?></button>
                <?php if(array_filter($filters)): ?>
                    <a class="btn btn-ghost" href="<?php echo e(route('reports.index', ['year' => $year])); ?>"><?php echo e(__('إعادة تعيين')); ?></a>
                <?php endif; ?>
            </form>
            <div class="help mt-1"><?php echo e(__('اختر صفحة معينة لعرض تقرير تفصيلي بإعلاناتها جاهز للطباعة أو الحفظ PDF.')); ?></div>
        </div>
    </div>

    <div class="print-head">
        <div class="print-brand"><?php echo e(\App\Models\Setting::companyName()); ?></div>
        <h1>
            <?php echo e($brand ? __('تقرير الصفحة: :name', ['name' => $brand->name]) : __('التقرير الشهري لكل الصفحات')); ?>

        </h1>
        <div class="print-meta">
            <?php echo e(__('الفترة')); ?>: <strong><?php echo e($rangeFrom); ?></strong> — <strong><?php echo e($rangeTo); ?></strong>
            · <?php echo e(__('تاريخ الطباعة')); ?>: <strong><?php echo e(now()->format('d/m/Y H:i')); ?></strong>
        </div>
    </div>

    <div class="stats">
        <div class="stat">
            <div class="stat-label"><?php echo e(__('إجمالي المصروف')); ?></div>
            <div class="stat-value"><?php echo e(usd($grandTotal)); ?></div>
            <div class="stat-hint"><?php echo e(lyd($grandTotalLyd)); ?></div>
        </div>
        <div class="stat tone-green">
            <div class="stat-label"><?php echo e(__('المدفوع')); ?></div>
            <div class="stat-value"><?php echo e(usd($totals->paid())); ?></div>
            <div class="stat-hint"><?php echo e(lyd($totals->paidInLyd())); ?></div>
        </div>
        <div class="stat <?php echo e($totals->isSettled() ? 'tone-green' : 'tone-red'); ?>">
            <div class="stat-label"><?php echo e(__('المتبقي')); ?></div>
            <div class="stat-value"><?php echo e(usd($totals->remainingUsd())); ?></div>
            <div class="stat-hint"><?php echo e(lyd($totals->remainingLyd())); ?></div>
        </div>
        <div class="stat tone-amber">
            <div class="stat-label"><?php echo e(__('عدد الإعلانات')); ?></div>
            <div class="stat-value"><?php echo e(num($rows->sum('entries'))); ?></div>
            <div class="stat-hint"><?php echo e($brand ? $brand->name : __('كل الصفحات')); ?></div>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <div>
                <div class="card-title"><?php echo e(__('المصروف حسب الصفحة والشهر')); ?></div>
                <div class="card-sub"><?php echo e(__('القيم بالدولار حسب تاريخ بداية الإعلان')); ?></div>
            </div>
        </div>
        <div class="card-body tight">
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th><?php echo e(__('الصفحة')); ?></th>
                            <?php $__currentLoopData = $months; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $month): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <th class="center"><?php echo e($month); ?></th>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <th><?php echo e(__('الإجمالي')); ?></th>
                            <th><?php echo e(__('بالدينار')); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td>
                                    <span class="badge"
                                          style="background: <?php echo e($row['brand']->color); ?>1a; color: <?php echo e($row['brand']->color); ?>">
                                        <?php echo e($row['brand']->name); ?>

                                    </span>
                                </td>
                                <?php $__currentLoopData = $row['months']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $month => $total): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <td class="center num <?php echo e($total > 0 ? '' : 'muted'); ?>">
                                        <?php echo e($total > 0 ? num($total, 2) : '—'); ?>

                                    </td>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <td class="money"><?php echo e(usd($row['total'])); ?></td>
                                <td class="money"><?php echo e(lyd($row['total_lyd'])); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td><?php echo e(__('الإجمالي')); ?></td>
                            <?php $__currentLoopData = $monthTotals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $total): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <td class="center num"><?php echo e($total > 0 ? num($total, 2) : '—'); ?></td>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <td class="money"><?php echo e(usd($grandTotal)); ?></td>
                            <td class="money"><?php echo e(lyd($grandTotalLyd)); ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        <div class="card-foot small muted">
            <?php echo e(__('الأرقام تمثل «القيمة النهائية» (المصروف الفعلي) لكل إعلان، مجمّعة حسب شهر بداية الحملة، والدينار محسوب بسعر صرف كل إعلان.')); ?>

        </div>
    </div>

    <?php if($brand): ?>
        <div class="card mt-2 print-keep">
            <div class="card-head">
                <div>
                    <div class="card-title"><?php echo e(__('تقرير تفصيلي')); ?> — <?php echo e($brand->name); ?></div>
                    <div class="card-sub">
                        <?php echo e(__(':count إعلان في الفترة المحددة', ['count' => num($entries->count())])); ?>

                    </div>
                </div>
                <div class="actions no-print">
                    <a class="btn btn-ghost btn-sm"
                       href="<?php echo e(route('export.entries', ['brand' => $brand->id, 'from' => $rangeFrom, 'to' => $rangeTo])); ?>">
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
                </div>
            </div>
            <div class="card-body tight">
                <?php if($entries->isEmpty()): ?>
                    <div class="empty">
                        <strong><?php echo e(__('لا إعلانات في هذه الفترة')); ?></strong>
                        <?php echo e(__('جرّب توسيع الفترة أو اختيار صفحة أخرى.')); ?>

                    </div>
                <?php else: ?>
                    <div class="table-wrap">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th><?php echo e(__('الفترة')); ?></th>
                                    <th><?php echo e(__('الإعلان')); ?></th>
                                    <th><?php echo e(__('القيمة')); ?></th>
                                    <th><?php echo e(__('القيمة النهائية')); ?></th>
                                    <th class="col-rate"><?php echo e(__('سعر الصرف')); ?></th>
                                    <th><?php echo e(__('القيمة بالدينار')); ?></th>
                                    <th><?php echo e(__('الحالة')); ?></th>
                                    <th><?php echo e(__('ملاحظات')); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $entries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $entry): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td class="row-num"><?php echo e($loop->iteration); ?></td>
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
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3"><?php echo e(__('إجمالي المعروض')); ?></td>
                                    <td class="money"><?php echo e(usd($entries->sum('budget'))); ?></td>
                                    <td class="money"><?php echo e(usd($entries->sum('spent'))); ?></td>
                                    <td class="col-rate"></td>
                                    <td class="money"><?php echo e(lyd($entries->sum(fn ($e) => $e->spentLyd()))); ?></td>
                                    <td colspan="2"></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
            <div class="card-foot small muted no-print">
                <?php echo e(__('عمود سعر الصرف يُخفى تلقائياً عند الطباعة، وتظهر بقية البيانات.')); ?>

            </div>
        </div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u248377748/domains/famous-olivedrab-cobra-62.hostingersite.com/public_html/resources/views/reports/index.blade.php ENDPATH**/ ?>