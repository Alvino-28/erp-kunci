<?php ($title = 'Laporan Pembelian'); ?>
<?php ($subtitle = 'Pantau transaksi pembelian pada halaman terpisah agar lebih rapi dan mudah ditinjau.'); ?>


<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <section class="toolbar-card">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <h3 class="section-title">Filter laporan pembelian</h3>
                <p class="section-description">Pilih periode, supplier, atau item untuk mempersempit data pembelian yang ditampilkan.</p>
            </div>

            <div class="page-actions">
                <a href="<?php echo e(route('reports.index')); ?>" class="btn-secondary">Kembali ke Reports</a>
            </div>
        </div>

        <form method="GET" action="<?php echo e(route('reports.purchases')); ?>" class="mt-6 grid gap-3 md:grid-cols-2 xl:grid-cols-4">
            <input type="date" name="date_from" class="input" value="<?php echo e(request('date_from')); ?>">
            <input type="date" name="date_to" class="input" value="<?php echo e(request('date_to')); ?>">

            <select name="supplier_id" class="select">
                <option value="">Semua supplier</option>
                <?php $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $supplier): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($supplier->id); ?>" <?php if(request('supplier_id')==$supplier->id): echo 'selected'; endif; ?>>
                    <?php echo e($supplier->name); ?>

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
            <a href="<?php echo e(route('reports.export.excel', array_merge(['type' => 'purchases'], request()->query()))); ?>" class="btn-primary w-full">
                Export Excel Pembelian
            </a>
            <a href="<?php echo e(route('reports.export.pdf', array_merge(['type' => 'purchases'], request()->query()))); ?>" class="btn-secondary w-full">
                Export PDF Pembelian
            </a>
        </div>
    </section>

    <section class="table-wrap">
        <div class="section-header">
            <div>
                <h3 class="section-title">Laporan pembelian</h3>
                <p class="section-description">Ringkasan nomor pembelian, tanggal, jumlah item, dan total pembelian.</p>
            </div>
            <span class="badge badge-success">
                <?php echo e(number_format($purchaseSummary['total_transactions'] ?? 0, 0, ',', '.')); ?> transaksi
            </span>
        </div>

        <div class="table-scroll">
            <table class="table">
                <thead>
                    <tr>
                        <th>No Pembelian</th>
                        <th>Tanggal</th>
                        <th>Qty</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $purchaseRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td>
                            <p class="table-cell-title"><?php echo e($row->purchase_number); ?></p>
                        </td>
                        <td><?php echo e($row->purchase_date?->format('d/m/Y')); ?></td>
                        <td><?php echo e(number_format($row->details->sum('quantity'), 0, ',', '.')); ?></td>
                        <td class="font-semibold text-slate-900">
                            Rp <?php echo e(number_format($row->total_amount ?? 0, 0, ',', '.')); ?>

                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="4" class="table-empty">Belum ada data pembelian.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="2">Total Halaman Ini</td>
                        <td>
                            <?php echo e(number_format(
                                (method_exists($purchaseRows, 'getCollection') ? $purchaseRows->getCollection() : collect($purchaseRows))
                                    ->sum(function ($row) {
                                        return $row->details->sum('quantity');
                                    }),
                                0, ',', '.'
                            )); ?>

                        </td>
                        <td>
                            Rp <?php echo e(number_format(
                                (method_exists($purchaseRows, 'getCollection') ? $purchaseRows->getCollection() : collect($purchaseRows))
                                    ->sum(function ($row) {
                                        return (int) ($row->total_amount ?? 0);
                                    }),
                                0, ',', '.'
                            )); ?>

                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="mt-4">
            <?php echo e($purchaseRows->links()); ?>

        </div>
    </section>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\keydup-erp-laravel\resources\views/reports/purchases.blade.php ENDPATH**/ ?>