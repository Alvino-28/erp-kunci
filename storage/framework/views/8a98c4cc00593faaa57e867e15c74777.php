<?php if(session('success')): ?>
    <div class="alert alert-success">
        <div class="alert__icon">
            <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5 stroke-current" stroke-width="2">
                <path d="M5 13l4 4L19 7" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
        <div class="min-w-0">
            <p class="font-semibold">Berhasil</p>
            <p class="mt-1 leading-6"><?php echo e(session('success')); ?></p>
        </div>
    </div>
<?php endif; ?>

<?php if(session('error')): ?>
    <div class="alert alert-danger">
        <div class="alert__icon">
            <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5 stroke-current" stroke-width="2">
                <path d="M12 8v4m0 4h.01M10.29 3.86l-8 13.86A1 1 0 003.14 19h15.72a1 1 0 00.85-1.5l-8-13.86a1 1 0 00-1.72 0z" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
        <div class="min-w-0">
            <p class="font-semibold">Terjadi kendala</p>
            <p class="mt-1 leading-6"><?php echo e(session('error')); ?></p>
        </div>
    </div>
<?php endif; ?>

<?php if($errors->any()): ?>
    <div class="alert alert-danger">
        <div class="alert__icon">
            <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5 stroke-current" stroke-width="2">
                <path d="M12 9v4m0 4h.01M10.29 3.86l-8 13.86A1 1 0 003.14 19h15.72a1 1 0 00.85-1.5l-8-13.86a1 1 0 00-1.72 0z" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
        <div class="min-w-0">
            <p class="font-semibold">Mohon periksa kembali data input</p>
            <ul class="mt-2 list-disc space-y-1 pl-5 leading-6">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    </div>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\keydup-erp-laravel\resources\views/partials/flash.blade.php ENDPATH**/ ?>