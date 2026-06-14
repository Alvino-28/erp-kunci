<?php ($title = 'Supplier'); ?>
<?php ($subtitle = 'Kelola data supplier untuk menjaga alur pembelian tetap terorganisir.'); ?>


<?php $__env->startSection('content'); ?>
<div class="grid gap-6 xl:grid-cols-[390px,minmax(0,1fr)]" x-data="{ openModal: null }" @keydown.escape.window="openModal = null">
    <section class="card p-6 xl:sticky xl:top-24">
        <div>
            <h3 class="section-title">Tambah supplier</h3>
            <p class="section-description">Simpan informasi supplier secara lengkap agar proses pembelian lebih cepat dan rapi.</p>
        </div>

        <form method="POST" action="<?php echo e(route('suppliers.store')); ?>" class="mt-6 space-y-5">
            <?php echo csrf_field(); ?>

            <div>
                <label class="form-label">Nama Supplier</label>
                <input type="text" name="name" class="input" value="<?php echo e(old('name')); ?>" placeholder="Nama supplier" required>
            </div>

            <div class="form-grid">
                <div>
                    <label class="form-label">Telepon</label>
                    <input type="text" name="phone" class="input" value="<?php echo e(old('phone')); ?>" placeholder="08xxxxxxxxxx">
                </div>

                <div>
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="input" value="<?php echo e(old('email')); ?>" placeholder="supplier@email.com">
                </div>
            </div>

            <div>
                <label class="form-label">Alamat</label>
                <textarea name="address" class="textarea" placeholder="Alamat supplier"><?php echo e(old('address')); ?></textarea>
            </div>

            <div>
                <label class="form-label">Catatan</label>
                <textarea name="notes" class="textarea" placeholder="Catatan tambahan"><?php echo e(old('notes')); ?></textarea>
            </div>

            <label class="checkbox-label">
                <input type="checkbox" name="is_active" value="1" checked>
                <span>Supplier aktif</span>
            </label>

            <div class="page-actions">
                <button class="btn-primary">Simpan Supplier</button>
            </div>
        </form>
    </section>

    <section class="table-wrap">
        <div class="section-header">
            <div>
                <h3 class="section-title">Daftar supplier</h3>
                <p class="section-description">Pantau status supplier, jumlah item terkait, dan akses edit lebih cepat.</p>
            </div>
            <span class="badge badge-neutral"><?php echo e($suppliers->count()); ?> supplier</span>
        </div>

        <div class="table-scroll">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama Supplier</th>
                        <th>Kontak</th>
                        <th>Alamat</th>
                        <th>Status</th>
                        <th>Jumlah Item</th>
                        <th class="w-44">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $supplier): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td>
                                <p class="table-cell-title"><?php echo e($supplier->name); ?></p>
                                <p class="table-cell-subtitle"><?php echo e($supplier->email ?? 'Tanpa email'); ?></p>
                            </td>
                            <td><?php echo e($supplier->phone ?? '-'); ?></td>
                            <td><?php echo e($supplier->address ?? '-'); ?></td>
                            <td>
                                <span class="badge <?php echo e($supplier->is_active ? 'badge-success' : 'badge-danger'); ?>">
                                    <?php echo e($supplier->is_active ? 'Aktif' : 'Nonaktif'); ?>

                                </span>
                            </td>
                            <td><?php echo e(number_format($supplier->items_count, 0, ',', '.')); ?></td>
                            <td>
                                <div class="flex flex-wrap gap-2">
                                    <button type="button" class="btn-secondary px-3 py-2" @click="openModal = 'edit-supplier-<?php echo e($supplier->id); ?>'">Edit</button>

                                    <form method="POST" action="<?php echo e(route('suppliers.destroy', $supplier)); ?>" onsubmit="return confirm('Hapus supplier ini?')">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button class="btn-danger px-3 py-2">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="table-empty">Belum ada data supplier.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <?php $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $supplier): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div
            x-cloak
            x-show="openModal === 'edit-supplier-<?php echo e($supplier->id); ?>'"
            x-transition.opacity
            class="modal-backdrop"
            @click.self="openModal = null">
            <div class="modal-panel max-w-2xl">
                <div class="mb-5 flex items-start justify-between gap-4">
                    <div>
                        <h3 class="text-xl font-semibold text-slate-950">Edit supplier</h3>
                        <p class="mt-1 text-sm text-slate-500">Perbarui detail supplier tanpa mengubah relasi data pembelian.</p>
                    </div>
                    <button type="button" class="btn-ghost h-11 w-11 rounded-2xl px-0" @click="openModal = null">
                        <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5 stroke-current" stroke-width="2">
                            <path d="M6 6l12 12M18 6L6 18" stroke-linecap="round"/>
                        </svg>
                    </button>
                </div>

                <form method="POST" action="<?php echo e(route('suppliers.update', $supplier)); ?>" class="space-y-5">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>

                    <div>
                        <label class="form-label">Nama Supplier</label>
                        <input type="text" name="name" class="input" value="<?php echo e($supplier->name); ?>" required>
                    </div>

                    <div class="form-grid">
                        <div>
                            <label class="form-label">Telepon</label>
                            <input type="text" name="phone" class="input" value="<?php echo e($supplier->phone); ?>">
                        </div>

                        <div>
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="input" value="<?php echo e($supplier->email); ?>">
                        </div>
                    </div>

                    <div>
                        <label class="form-label">Alamat</label>
                        <textarea name="address" class="textarea"><?php echo e($supplier->address); ?></textarea>
                    </div>

                    <div>
                        <label class="form-label">Catatan</label>
                        <textarea name="notes" class="textarea"><?php echo e($supplier->notes); ?></textarea>
                    </div>

                    <label class="checkbox-label">
                        <input type="checkbox" name="is_active" value="1" <?php if($supplier->is_active): echo 'checked'; endif; ?>>
                        <span>Supplier aktif</span>
                    </label>

                    <div class="page-actions justify-end">
                        <button type="button" class="btn-secondary" @click="openModal = null">Batal</button>
                        <button class="btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\keydup-erp-laravel\resources\views/suppliers/index.blade.php ENDPATH**/ ?>