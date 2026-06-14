<div class="space-y-6">
    <section class="form-section">
        <div class="mb-5">
            <h3 class="form-section-title">Informasi dasar item</h3>
            <p class="form-section-description">Lengkapi identitas utama item untuk memudahkan pencarian dan pemetaan data.</p>
        </div>

        <div class="form-grid">
            <div>
                <label class="form-label">ID Item</label>
                <input type="text" name="item_code" class="input" value="<?php echo e(old('item_code', $item->item_code ?? '')); ?>" placeholder="Contoh: ITM-0001" required>
                <p class="form-hint">Gunakan kode unik yang konsisten agar item mudah dicari.</p>
            </div>

            <div>
                <label class="form-label">Nama Item</label>
                <input type="text" name="name" class="input" value="<?php echo e(old('name', $item->name ?? '')); ?>" placeholder="Nama item" required>
            </div>
        </div>
    </section>

    <section class="form-section">
        <div class="mb-5">
            <h3 class="form-section-title">Klasifikasi & relasi</h3>
            <p class="form-section-description">Hubungkan item ke kategori, sub kategori, dan supplier terkait.</p>
        </div>

        <div class="form-grid-4">
            <div>
                <label class="form-label">Kategori</label>
                <select name="category_id" id="categorySelect" class="select" required>
                    <option value="">Pilih kategori</option>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($category->id); ?>" <?php if(old('category_id', $item->category_id ?? '') == $category->id): echo 'selected'; endif; ?>><?php echo e($category->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div>
                <label class="form-label">Sub Kategori</label>
                <select name="sub_category_id" id="subCategorySelect" class="select" required>
                    <option value="">Pilih sub kategori</option>
                </select>
            </div>

            <div>
                <label class="form-label">Jenis Barang</label>
                <input type="text" name="item_type" class="input" value="<?php echo e(old('item_type', $item->item_type ?? '')); ?>" placeholder="Contoh: Kunci rumah / Kunci motor" required>
            </div>

            <div>
                <label class="form-label">Supplier</label>
                <select name="supplier_id" class="select" required>
                    <option value="">Pilih supplier</option>
                    <?php $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $supplier): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($supplier->id); ?>" <?php if(old('supplier_id', $item->supplier_id ?? '') == $supplier->id): echo 'selected'; endif; ?>><?php echo e($supplier->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
        </div>
    </section>

    <section class="form-section">
        <div class="mb-5">
            <h3 class="form-section-title">Stok & harga</h3>
            <p class="form-section-description">Atur status, stok awal, batas minimum, harga beli, dan harga jual.</p>
        </div>

        <div class="form-grid-4">
            <div>
                <label class="form-label">Status</label>
                <select name="status" class="select" required>
                    <?php $__currentLoopData = ['Aktif', 'Nonaktif']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($status); ?>" <?php if(old('status', $item->status ?? 'Aktif') == $status): echo 'selected'; endif; ?>><?php echo e($status); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div>
                <label class="form-label">Stok Awal</label>
                <input type="number" name="initial_stock" class="input" min="0" value="<?php echo e(old('initial_stock', $item->initial_stock ?? 0)); ?>" required>
            </div>

            <div>
                <label class="form-label">Harga Beli</label>
                <input type="number" name="purchase_price" class="input" min="0" step="0.01" value="<?php echo e(old('purchase_price', $item->purchase_price ?? 0)); ?>" required>
            </div>

            <div>
                <label class="form-label">Harga Jual</label>
                <input type="number" name="unit_price" class="input" min="0" step="0.01" value="<?php echo e(old('unit_price', $item->unit_price ?? 0)); ?>" required>
            </div>

            <div>
                <label class="form-label">Stok Minimum</label>
                <input type="number" name="min_stock" class="input" min="0" value="<?php echo e(old('min_stock', $item->min_stock ?? 5)); ?>" required>
                <p class="form-hint">Digunakan untuk mendeteksi item dengan stok menipis.</p>
            </div>
        </div>
    </section>

    <section class="form-section">
        <div class="mb-5">
            <h3 class="form-section-title">Deskripsi item</h3>
            <p class="form-section-description">Tambahkan informasi pelengkap bila diperlukan.</p>
        </div>

        <div>
            <label class="form-label">Deskripsi</label>
            <textarea name="description" class="textarea" placeholder="Catatan atau deskripsi item"><?php echo e(old('description', $item->description ?? '')); ?></textarea>
        </div>
    </section>
</div>

<div class="page-actions mt-6">
    <button class="btn-primary">Simpan</button>
    <a href="<?php echo e(route('items.index')); ?>" class="btn-secondary">Kembali</a>
</div>

<?php
$subCategoryOptions = $subCategories->map(function ($subCategory) {
    return [
        'id' => $subCategory->id,
        'category_id' => $subCategory->category_id,
        'name' => $subCategory->name,
    ];
})->values();

$selectedSubCategoryId = old('sub_category_id', $item->sub_category_id ?? '');
?>

<?php $__env->startPush('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const categorySelect = document.getElementById('categorySelect');
        const subCategorySelect = document.getElementById('subCategorySelect');

        if (!categorySelect || !subCategorySelect) {
            return;
        }

        const subCategories = <?php echo json_encode($subCategoryOptions, 15, 512) ?>;
        const selectedSubCategoryId = <?php echo json_encode((string) $selectedSubCategoryId, 15, 512) ?>;

        function renderSubCategories() {
            const selectedCategoryId = categorySelect.value;

            subCategorySelect.innerHTML = '<option value="">Pilih sub kategori</option>';

            subCategories
                .filter(function(subCategory) {
                    return String(subCategory.category_id) === String(selectedCategoryId);
                })
                .forEach(function(subCategory) {
                    const option = document.createElement('option');

                    option.value = subCategory.id;
                    option.textContent = subCategory.name;

                    if (String(subCategory.id) === String(selectedSubCategoryId)) {
                        option.selected = true;
                    }

                    subCategorySelect.appendChild(option);
                });
        }

        categorySelect.addEventListener('change', renderSubCategories);
        renderSubCategories();
    });
</script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\xampp\htdocs\keydup-erp-laravel\resources\views/items/_form.blade.php ENDPATH**/ ?>