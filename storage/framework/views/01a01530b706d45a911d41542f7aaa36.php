<?php ($title = 'Sub Kategori'); ?>
<?php ($subtitle = 'Kelola struktur turunan kategori untuk klasifikasi item yang lebih presisi.'); ?>


<?php $__env->startSection('content'); ?>
<div class="grid gap-6 xl:grid-cols-[380px,minmax(0,1fr)]" x-data="{ openModal: null }" @keydown.escape.window="openModal = null">
    <section class="card p-6 xl:sticky xl:top-24">
        <div>
            <h3 class="section-title">Tambah sub kategori</h3>
            <p class="section-description">Gunakan sub kategori untuk memecah kelompok item menjadi lebih spesifik.</p>
        </div>

        <form method="POST" action="<?php echo e(route('sub-categories.store')); ?>" class="mt-6 space-y-5">
            <?php echo csrf_field(); ?>

            <div>
                <label class="form-label">Kategori</label>
                <select name="category_id" class="select" required>
                    <option value="">Pilih kategori</option>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($category->id); ?>" <?php if(old('category_id') == $category->id): echo 'selected'; endif; ?>><?php echo e($category->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div>
                <label class="form-label">Nama Sub Kategori</label>
                <input type="text" name="name" class="input" value="<?php echo e(old('name')); ?>" placeholder="Contoh: Rumah Tinggal / Mobil / Brankas" required>
            </div>

            <div>
                <label class="form-label">Deskripsi</label>
                <textarea name="description" class="textarea" placeholder="Tambahkan deskripsi singkat jika diperlukan"><?php echo e(old('description')); ?></textarea>
            </div>

            <label class="checkbox-label">
                <input type="checkbox" name="is_active" value="1" checked>
                <span>Sub kategori aktif</span>
            </label>

            <div class="page-actions">
                <button class="btn-primary">Simpan Sub Kategori</button>
            </div>
        </form>
    </section>

    <section class="table-wrap">
        <div class="section-header">
            <div>
                <h3 class="section-title">Daftar sub kategori</h3>
                <p class="section-description">Lihat relasi sub kategori terhadap kategori utama dan jumlah item terkait.</p>
            </div>
            <span class="badge badge-neutral"><?php echo e($subCategories->count()); ?> sub kategori</span>
        </div>

        <div class="table-scroll">
            <table class="table">
                <thead>
                    <tr>
                        <th>Sub Kategori</th>
                        <th>Kategori</th>
                        <th>Deskripsi</th>
                        <th>Status</th>
                        <th>Item</th>
                        <th class="w-44">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $subCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subCategory): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td>
                                <p class="table-cell-title"><?php echo e($subCategory->name); ?></p>
                            </td>
                            <td><?php echo e($subCategory->category?->name); ?></td>
                            <td><?php echo e($subCategory->description ?? '-'); ?></td>
                            <td>
                                <span class="badge <?php echo e($subCategory->is_active ? 'badge-success' : 'badge-danger'); ?>">
                                    <?php echo e($subCategory->is_active ? 'Aktif' : 'Nonaktif'); ?>

                                </span>
                            </td>
                            <td><?php echo e(number_format($subCategory->items_count, 0, ',', '.')); ?></td>
                            <td>
                                <div class="flex flex-wrap gap-2">
                                    <button type="button" class="btn-secondary px-3 py-2" @click="openModal = 'edit-sub-category-<?php echo e($subCategory->id); ?>'">Edit</button>

                                    <form method="POST" action="<?php echo e(route('sub-categories.destroy', $subCategory)); ?>" onsubmit="return confirm('Hapus sub kategori ini?')">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button class="btn-danger px-3 py-2">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="table-empty">Belum ada data sub kategori.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <?php $__currentLoopData = $subCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subCategory): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div
            x-cloak
            x-show="openModal === 'edit-sub-category-<?php echo e($subCategory->id); ?>'"
            x-transition.opacity
            class="modal-backdrop"
            @click.self="openModal = null">
            <div class="modal-panel max-w-xl">
                <div class="mb-5 flex items-start justify-between gap-4">
                    <div>
                        <h3 class="text-xl font-semibold text-slate-950">Edit sub kategori</h3>
                        <p class="mt-1 text-sm text-slate-500">Perbarui sub kategori tanpa mengubah flow transaksi yang ada.</p>
                    </div>
                    <button type="button" class="btn-ghost h-11 w-11 rounded-2xl px-0" @click="openModal = null">
                        <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5 stroke-current" stroke-width="2">
                            <path d="M6 6l12 12M18 6L6 18" stroke-linecap="round"/>
                        </svg>
                    </button>
                </div>

                <form method="POST" action="<?php echo e(route('sub-categories.update', $subCategory)); ?>" class="space-y-5">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>

                    <div>
                        <label class="form-label">Kategori</label>
                        <select name="category_id" class="select" required>
                            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($category->id); ?>" <?php if($subCategory->category_id == $category->id): echo 'selected'; endif; ?>><?php echo e($category->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Nama Sub Kategori</label>
                        <input type="text" name="name" class="input" value="<?php echo e($subCategory->name); ?>" required>
                    </div>

                    <div>
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" class="textarea"><?php echo e($subCategory->description); ?></textarea>
                    </div>

                    <label class="checkbox-label">
                        <input type="checkbox" name="is_active" value="1" <?php if($subCategory->is_active): echo 'checked'; endif; ?>>
                        <span>Sub kategori aktif</span>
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

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\keydup-erp-laravel\resources\views/sub-categories/index.blade.php ENDPATH**/ ?>