<?php $__env->startSection('content'); ?>
<?php
$pageCollection = method_exists($inventories, 'getCollection')
? $inventories->getCollection()
: collect($inventories);

$pageTotalOpening = $pageCollection->sum(function ($inventory) {
return (int) ($inventory->opening_stock ?? 0);
});

$pageTotalReceived = $pageCollection->sum(function ($inventory) {
return (int) ($inventory->received_qty ?? 0);
});

$pageTotalDuplicate = $pageCollection->sum(function ($inventory) {
return (int) ($inventory->duplicate_qty ?? 0);
});

$pageTotalCurrent = $pageCollection->sum(function ($inventory) {
return (int) ($inventory->current_stock ?? 0);
});
?>
<div class="space-y-6" x-data="{ openAdjustment: false }">
    <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
        <article class="stat-card">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="stat-card__label">Data Inventaris</p>
                    <p class="stat-card__value"><?php echo e(number_format($stats['total_items'], 0, ',', '.')); ?></p>
                    <p class="stat-card__meta">Jumlah item inventaris yang tampil saat ini.</p>
                </div>
                <div class="stat-card__icon">
                    <svg viewBox="0 0 24 24" fill="none" class="stroke-current" stroke-width="1.8">
                        <path d="M5 7h14M5 12h14M5 17h8M4 4h16v16H4z" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>
            </div>
        </article>

        <article class="stat-card">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="stat-card__label">Stok Menipis</p>
                    <p class="stat-card__value"><?php echo e(number_format($stats['low_stock_count'], 0, ',', '.')); ?></p>
                    <p class="stat-card__meta">Item yang sudah menyentuh batas minimum stok.</p>
                </div>
                <div class="stat-card__icon">
                    <svg viewBox="0 0 24 24" fill="none" class="stroke-current" stroke-width="1.8">
                        <path d="M12 9v4m0 4h.01M10.29 3.86l-8 13.86A1 1 0 003.14 19h15.72a1 1 0 00.85-1.5l-8-13.86a1 1 0 00-1.72 0z" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>
            </div>
        </article>

        <article class="stat-card">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="stat-card__label">Total Stok Awal</p>
                    <p class="stat-card__value"><?php echo e(number_format($stats['total_opening'], 0, ',', '.')); ?></p>
                    <p class="stat-card__meta">Akumulasi stok awal berdasarkan data inventaris saat ini.</p>
                </div>
                <div class="stat-card__icon">
                    <svg viewBox="0 0 24 24" fill="none" class="stroke-current" stroke-width="1.8">
                        <path d="M12 4v16M6 10l6-6 6 6" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>
            </div>
        </article>

        <article class="stat-card">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="stat-card__label">Total Stok Akhir</p>
                    <p class="stat-card__value"><?php echo e(number_format($stats['total_current'], 0, ',', '.')); ?></p>
                    <p class="stat-card__meta">Ringkasan stok saat ini setelah seluruh pergerakan tercatat.</p>
                </div>
                <div class="stat-card__icon">
                    <svg viewBox="0 0 24 24" fill="none" class="stroke-current" stroke-width="1.8">
                        <path d="M12 20V4m6 10l-6 6-6-6" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>
            </div>
        </article>
    </div>

    <div class="grid gap-6 xl:grid-cols-[minmax(0,1.7fr),380px]">
        <section class="space-y-6">
            <div class="toolbar-card">
                <div class="toolbar-card">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                        <div>
                            <h3 class="section-title">Filter & aksi inventaris</h3>
                            <p class="section-description">
                                Cari item berdasarkan nama, kategori, sub kategori, atau tampilkan stok menipis saja.
                            </p>
                        </div>

                        <div class="page-actions">
                            <button type="button" class="btn-primary" @click="openAdjustment = true">
                                Penyesuaian Stok
                            </button>
                        </div>
                    </div>

                    <form method="GET" action="<?php echo e(route('inventory.index')); ?>" class="mt-6 space-y-4">
                        <div class="grid gap-3 md:grid-cols-2 xl:grid-cols-4">
                            <div>
                                <label for="search" class="form-label">Cari nama item</label>
                                <input
                                    type="text"
                                    name="search"
                                    id="search"
                                    value="<?php echo e(request('search')); ?>"
                                    class="input"
                                    placeholder="Masukkan nama item">
                            </div>

                            <div>
                                <label for="category_id" class="form-label">Kategori</label>
                                <select name="category_id" id="category_id" class="select">
                                    <option value="">Semua kategori</option>
                                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($category->id); ?>" <?php if(request('category_id')==$category->id): echo 'selected'; endif; ?>>
                                        <?php echo e($category->name); ?>

                                    </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            <div>
                                <label for="sub_category_id" class="form-label">Sub kategori</label>
                                <select name="sub_category_id" id="sub_category_id" class="select">
                                    <option value="">Semua sub kategori</option>
                                    <?php $__currentLoopData = $subCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subCategory): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($subCategory->id); ?>" <?php if(request('sub_category_id')==$subCategory->id): echo 'selected'; endif; ?>>
                                        <?php echo e($subCategory->name); ?>

                                    </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            <div class="flex items-end">
                                <label class="inline-flex w-full items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-sm font-medium text-slate-700">
                                    <input
                                        type="checkbox"
                                        name="low_stock"
                                        value="1"
                                        <?php if(request('low_stock')): echo 'checked'; endif; ?>>
                                    <span>Tampilkan stok menipis saja</span>
                                </label>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <button type="submit" class="btn-secondary">Terapkan</button>
                            <a href="<?php echo e(route('inventory.index')); ?>" class="btn-secondary">Reset</a>
                        </div>
                    </form>
                </div>

                <section class="table-wrap">
                    <div class="section-header">
                        <div>
                            <h3 class="section-title">Posisi stok item</h3>
                            <p class="section-description">Stok awal, barang diterima, duplikasi, dan stok akhir dalam satu tabel yang lebih mudah dibaca.</p>
                        </div>
                        <span class="badge badge-neutral"><?php echo e(number_format($stats['total_items'], 0, ',', '.')); ?> item tampil</span>
                    </div>

                    <div class="table-scroll">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Stok Awal</th>
                                    <th>Diterima</th>
                                    <th>Duplikat</th>
                                    <th>Stok Akhir</th>
                                    <th>Minimum</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $inventories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inventory): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td>
                                        <p class="table-cell-title"><?php echo e($inventory->item?->name); ?></p>
                                        <p class="table-cell-subtitle"><?php echo e($inventory->item?->item_code); ?></p>
                                    </td>
                                    <td><?php echo e(number_format($inventory->opening_stock, 0, ',', '.')); ?></td>
                                    <td><?php echo e(number_format($inventory->received_qty, 0, ',', '.')); ?></td>
                                    <td><?php echo e(number_format($inventory->duplicate_qty, 0, ',', '.')); ?></td>
                                    <td>
                                        <span class="badge <?php echo e($inventory->current_stock <= $inventory->minimum_stock ? 'badge-warning' : 'badge-info'); ?>">
                                            <?php echo e(number_format($inventory->current_stock, 0, ',', '.')); ?>

                                        </span>
                                    </td>
                                    <td><?php echo e(number_format($inventory->minimum_stock, 0, ',', '.')); ?></td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="6" class="table-empty">Belum ada inventory.</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td>Total Halaman Ini</td>
                                    <td><?php echo e(number_format($pageTotalOpening, 0, ',', '.')); ?></td>
                                    <td><?php echo e(number_format($pageTotalReceived, 0, ',', '.')); ?></td>
                                    <td><?php echo e(number_format($pageTotalDuplicate, 0, ',', '.')); ?></td>
                                    <td><?php echo e(number_format($pageTotalCurrent, 0, ',', '.')); ?></td>
                                    <td>-</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </section>

                <div class="mt-4">
                    <?php echo e($inventories->links()); ?>

                </div>
        </section>

        <aside class="card p-6">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h3 class="section-title">Histori pergerakan stok</h3>
                    <p class="section-description">Riwayat in, out, atau adjustment untuk mempermudah pelacakan perubahan stok.</p>
                </div>
                <span class="badge badge-neutral"><?php echo e($movements->count()); ?> log</span>
            </div>

            <div class="mt-5 space-y-3">
                <?php $__empty_1 = true; $__currentLoopData = $movements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $movement): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="rounded-[22px] border border-slate-200/80 bg-slate-50/80 p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="truncate font-semibold text-slate-900"><?php echo e($movement->item?->name); ?></p>
                            <p class="mt-1 text-xs text-slate-500"><?php echo e($movement->movement_date?->format('d/m/Y H:i')); ?></p>
                        </div>
                        <span class="badge <?php echo e($movement->movement_type === 'in' ? 'badge-success' : ($movement->movement_type === 'out' ? 'badge-danger' : 'badge-warning')); ?>">
                            <?php echo e(ucfirst($movement->movement_type)); ?>

                        </span>
                    </div>

                    <p class="mt-3 text-sm leading-6 text-slate-600"><?php echo e($movement->note); ?></p>
                    <p class="mt-3 text-xs text-slate-500">
                        Sebelum: <?php echo e(number_format($movement->before_stock, 0, ',', '.')); ?> • Sesudah: <?php echo e(number_format($movement->after_stock, 0, ',', '.')); ?>

                    </p>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="empty-state">
                    <div class="empty-state__icon">
                        <svg viewBox="0 0 24 24" fill="none" class="h-6 w-6 stroke-current" stroke-width="1.8">
                            <path d="M5 12h14M12 5v14" stroke-linecap="round" />
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-slate-900">Belum ada histori stok</p>
                        <p class="mt-1 text-sm text-slate-500">Pergerakan stok akan muncul di panel ini setelah ada transaksi atau penyesuaian.</p>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </aside>
    </div>

    <div
        x-cloak
        x-show="openAdjustment"
        x-transition.opacity
        class="modal-backdrop"
        @click.self="openAdjustment = false">
        <div class="modal-panel max-w-xl">
            <div class="mb-5 flex items-start justify-between gap-4">
                <div>
                    <h3 class="text-xl font-semibold text-slate-950">Penyesuaian stok manual</h3>
                    <p class="mt-1 text-sm text-slate-500">Gunakan fitur ini hanya saat perlu koreksi stok di luar flow transaksi normal.</p>
                </div>
                <button type="button" class="btn-ghost h-11 w-11 rounded-2xl px-0" @click="openAdjustment = false">
                    <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5 stroke-current" stroke-width="2">
                        <path d="M6 6l12 12M18 6L6 18" stroke-linecap="round" />
                    </svg>
                </button>
            </div>

            <form method="POST" action="<?php echo e(route('inventory.adjust')); ?>" class="space-y-5">
                <?php echo csrf_field(); ?>

                <div>
                    <label class="form-label">Item</label>
                    <select name="item_id" class="select" required>
                        <option value="">Pilih item</option>
                        <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($item->id); ?>"><?php echo e($item->item_code); ?> - <?php echo e($item->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div>
                    <label class="form-label">Stok Baru</label>
                    <input type="number" name="new_stock" class="input" min="0" required>
                </div>

                <div>
                    <label class="form-label">Catatan</label>
                    <textarea name="note" class="textarea" placeholder="Alasan penyesuaian stok"></textarea>
                </div>

                <div class="page-actions justify-end">
                    <button type="button" class="btn-secondary" @click="openAdjustment = false">Batal</button>
                    <button class="btn-primary">Simpan Penyesuaian</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\keydup-erp-laravel\resources\views/inventory/index.blade.php ENDPATH**/ ?>