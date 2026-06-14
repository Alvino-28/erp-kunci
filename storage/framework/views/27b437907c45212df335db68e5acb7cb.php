<?php ($title = 'Edit Item'); ?>
<?php ($subtitle = 'Perbarui data item yang sudah ada dengan tampilan form yang lebih nyaman dibaca.'); ?>


<?php $__env->startSection('content'); ?>
<div class="card p-6 sm:p-7">
    <div class="mb-6">
        <h3 class="section-title">Form edit item</h3>
        <p class="section-description">Perubahan akan tetap mengikuti struktur dan alur data item yang sudah berjalan.</p>
    </div>

    <form method="POST" action="<?php echo e(route('items.update', $item)); ?>">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>
        <?php echo $__env->make('items._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\keydup-erp-laravel\resources\views/items/edit.blade.php ENDPATH**/ ?>