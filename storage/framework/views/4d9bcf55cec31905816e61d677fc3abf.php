<?php ($title = 'Laporan Stok'); ?>
<?php ($subtitle = 'Pantau posisi stok item secara terpisah dengan filter supplier, kategori, dan item.'); ?>


<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <section class="toolbar-card">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <h3 class="section-title">Filter laporan stok</h3>
                <p class="section-description">Pilih supplier, kategori, atau item untuk mempersempit data stok yang ditampilkan.</p>
            </div>

            <div class="page-actions">
                <a href="<?php echo e(route('reports.index')); ?>" class="btn-secondary">Kembali ke Reports</a>
            </div>
        </div>

        <form method="GET" action="<?php echo e(route('reports.stock')); ?>" class="mt-6 grid gap-3 md:grid-cols-2 xl:grid-cols-4">
            <select name="supplier_id" class="select">
                <option value="">Semua supplier</option>
                <?php $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $supplier): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($supplier->id); ?>" <?php if(request('supplier_id')==$supplier->id): echo 'selected'; endif; ?>>
                    <?php echo e($supplier->name); ?>

                </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>

            <select name="category_id" class="select">
                <option value="">Semua kategori</option>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($category->id); ?>" <?php if(request('category_id')==$category->id): echo 'selected'; endif; ?>>
                    <?php echo e($category->name); ?>

                </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>

            <select name="item_id" class="select">
                <option value="">Semua item</option>
                <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($item->id); ?>" <?php if(request('item_id')==$item->id): echo 'selected'; endif; ?>>
                    <?php echo e($item->name); ?>

                </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>

            <button type="submit" class="btn-secondary">Filter Laporan</button>
        </form>

        <div class="mt-6 grid gap-3 md:grid-cols-2">
            <a href="<?php echo e(route('reports.export.excel', array_merge(['type' => 'stocks'], request()->query()))); ?>" class="btn-primary w-full">
                Export Excel Stok
            </a>
            <a href="<?php echo e(route('reports.export.pdf', array_merge(['type' => 'stocks'], request()->query()))); ?>" class="btn-secondary w-full">
                Export PDF Stok
            </a>
        </div>
    </section>

    <section class="table-wrap">
        <div class="section-header">
            <div>
                <h3 class="section-title">Laporan stok</h3>
                <p class="section-description">Ringkasan posisi stok awal dan stok akhir setiap item.</p>
            </div>
            <span class="badge badge-neutral">
                <?php echo e(number_format($inventorySummary['total_items'] ?? 0, 0, ',', '.')); ?> item
            </span>
        </div>

        <div class="table-scroll">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID Item</th>
                        <th>Nama</th>
                        <th>Supplier</th>
                        <th>Qty / Stok Awal</th>
                        <th>Qty / Stok Akhir</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $inventoryRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($row->item_code); ?></td>
                        <td>
                            <p class="table-cell-title"><?php echo e($row->name); ?></p>
                        </td>
                        <td><?php echo e($row->supplier?->name ?? '-'); ?></td>
                        <td><?php echo e(number_format($row->inventory?->opening_stock ?? 0, 0, ',', '.')); ?></td>
                        <td><?php echo e(number_format($row->inventory?->current_stock ?? 0, 0, ',', '.')); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="table-empty">Belum ada data stok.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3">Total Halaman Ini</td>
                        <td>
                            <?php echo e(number_format(
                                (method_exists($inventoryRows, 'getCollection') ? $inventoryRows->getCollection() : collect($inventoryRows))
                                    ->sum(function ($row) {
                                        return (int) ($row->inventory?->opening_stock ?? 0);
                                    }),
                                0, ',', '.'
                            )); ?>

                        </td>
                        <td>
                            <?php echo e(number_format(
                                (method_exists($inventoryRows, 'getCollection') ? $inventoryRows->getCollection() : collect($inventoryRows))
                                    ->sum(function ($row) {
                                        return (int) ($row->inventory?->current_stock ?? 0);
                                    }),
                                0, ',', '.'
                            )); ?>

                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="mt-4">
            <?php echo e($inventoryRows->links()); ?>

        </div>
    </section>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\keydup-erp-laravel\resources\views/reports/stock.blade.php ENDPATH**/ ?>