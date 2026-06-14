<?php ($title = 'Data Item'); ?>
<?php ($subtitle = 'Kelola master item, harga, supplier, dan status stok dengan tampilan yang lebih terstruktur.'); ?>


<?php $__env->startSection('content'); ?>
<section class="toolbar-card">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <h3 class="section-title">Filter data item</h3>
            <p class="section-description">Gunakan kombinasi pencarian, kategori, supplier, dan status untuk menemukan item lebih cepat.</p>
        </div>

        <div class="page-actions">
            <a href="<?php echo e(route('items.create')); ?>" class="btn-primary">Tambah Item</a>
        </div>
    </div>

    <form method="GET" class="mt-6 grid gap-3 md:grid-cols-2 xl:grid-cols-5">
        <input type="text" name="search" class="input" placeholder="Cari nama item / kode item" value="<?php echo e(request('search')); ?>">

        <select name="category_id" class="select">
            <option value="">Semua kategori</option>
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($category->id); ?>" <?php if(request('category_id') == $category->id): echo 'selected'; endif; ?>><?php echo e($category->name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>

        <select name="supplier_id" class="select">
            <option value="">Semua supplier</option>
            <?php $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $supplier): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($supplier->id); ?>" <?php if(request('supplier_id') == $supplier->id): echo 'selected'; endif; ?>><?php echo e($supplier->name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>

        <select name="status" class="select">
            <option value="">Semua status</option>
            <?php $__currentLoopData = ['Aktif', 'Nonaktif']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($status); ?>" <?php if(request('status') == $status): echo 'selected'; endif; ?>><?php echo e($status); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>

        <div class="action-group">
            <button class="btn-secondary w-full">Terapkan Filter</button>
            <a href="<?php echo e(route('items.index')); ?>" class="btn-secondary w-full text-center">Reset</a>
        </div>
    </form>
</section>

<section class="table-wrap">
    <div class="section-header">
        <div>
            <h3 class="section-title">Daftar item</h3>
            <p class="section-description">Informasi item disusun agar kode, kategori, status, dan stok lebih cepat dibaca.</p>
        </div>
        <span class="badge badge-neutral"><?php echo e($items->count()); ?> item tampil</span>
    </div>

    <div class="table-scroll">
        <table class="table">
            <thead>
                <tr>
                    <th>ID Item</th>
                    <th>Nama & Detail</th>
                    <th>Kategori</th>
                    <th>Supplier</th>
                    <th>Status</th>
                    <th>Stok</th>
                    <th>Harga Beli</th>
                    <th>Harga Jual</th>
                    <th class="w-44">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td>
                            <p class="table-cell-title"><?php echo e($item->item_code); ?></p>
                        </td>
                        <td>
                            <p class="table-cell-title"><?php echo e($item->name); ?></p>
                            <p class="table-cell-subtitle"><?php echo e($item->subCategory?->name ?? '-'); ?> • <?php echo e($item->item_type); ?></p>
                        </td>
                        <td><?php echo e($item->category?->name); ?></td>
                        <td><?php echo e($item->supplier?->name ?? '-'); ?></td>
                        <td>
                            <span class="badge <?php echo e($item->status === 'Aktif' ? 'badge-success' : 'badge-danger'); ?>"><?php echo e($item->status); ?></span>
                        </td>
                        <td>
                            <span class="badge <?php echo e(($item->inventory?->current_stock ?? 0) <= ($item->inventory?->minimum_stock ?? $item->min_stock) ? 'badge-warning' : 'badge-info'); ?>">
                                <?php echo e(number_format($item->inventory?->current_stock ?? $item->initial_stock, 0, ',', '.')); ?>

                            </span>
                        </td>
                        <td class="font-medium text-slate-900">Rp <?php echo e(number_format($item->purchase_price, 0, ',', '.')); ?></td>
                        <td class="font-medium text-slate-900">Rp <?php echo e(number_format($item->unit_price, 0, ',', '.')); ?></td>
                        <td>
                            <div class="flex flex-wrap gap-2">
                                <a href="<?php echo e(route('items.edit', $item)); ?>" class="btn-secondary px-3 py-2">Edit</a>
                                <form method="POST" action="<?php echo e(route('items.destroy', $item)); ?>" onsubmit="return confirm('Hapus item ini?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button class="btn-danger px-3 py-2">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="9" class="table-empty">Belum ada data item.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<div class="mt-4">
    <?php echo e($items->links()); ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\keydup-erp-laravel\resources\views/items/index.blade.php ENDPATH**/ ?>