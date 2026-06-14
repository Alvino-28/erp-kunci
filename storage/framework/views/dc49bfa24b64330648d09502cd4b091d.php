<?php ($title = 'Laporan'); ?>
<?php ($subtitle = 'Pilih halaman laporan yang ingin dibuka untuk melihat data stok, penjualan, atau pembelian secara terpisah.'); ?>


<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <section class="toolbar-card">
        <div>
            <h3 class="section-title">Pusat laporan</h3>
            <p class="section-description">
                Pilih jenis laporan yang ingin dibuka. Setiap laporan sekarang dipisahkan agar lebih fokus, rapi, dan mudah digunakan.
            </p>
        </div>

        <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            <a href="<?php echo e(route('reports.stock')); ?>" class="card p-6 transition hover:-translate-y-0.5 hover:shadow-lg">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 19h16M7 16V8m5 8V5m5 11v-6" />
                    </svg>
                </div>
                <h3 class="mt-4 text-lg font-semibold text-slate-900">Laporan Stok</h3>
                <p class="mt-2 text-sm leading-6 text-slate-500">
                    Menampilkan posisi stok item, stok awal, stok masuk, duplikat, dan stok akhir.
                </p>
                <div class="mt-5">
                    <span class="btn-secondary inline-flex">Buka Halaman</span>
                </div>
            </a>

            <a href="<?php echo e(route('reports.sales')); ?>" class="card p-6 transition hover:-translate-y-0.5 hover:shadow-lg">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 17l5-5 4 4 7-8" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 8h6v6" />
                    </svg>
                </div>
                <h3 class="mt-4 text-lg font-semibold text-slate-900">Laporan Penjualan</h3>
                <p class="mt-2 text-sm leading-6 text-slate-500">
                    Menampilkan transaksi penjualan lengkap dengan tanggal, qty, dan total penjualan.
                </p>
                <div class="mt-5">
                    <span class="btn-secondary inline-flex">Buka Halaman</span>
                </div>
            </a>

            <a href="<?php echo e(route('reports.purchases')); ?>" class="card p-6 transition hover:-translate-y-0.5 hover:shadow-lg">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-50 text-amber-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M7 11h10M8 15h8M10 19h4" />
                    </svg>
                </div>
                <h3 class="mt-4 text-lg font-semibold text-slate-900">Laporan Pembelian</h3>
                <p class="mt-2 text-sm leading-6 text-slate-500">
                    Menampilkan riwayat pembelian berdasarkan supplier, item, tanggal, qty, dan total pembelian.
                </p>
                <div class="mt-5">
                    <span class="btn-secondary inline-flex">Buka Halaman</span>
                </div>
            </a>
        </div>
    </section>

    <section class="toolbar-card">
        <div>
            <h3 class="section-title">Aksi cepat ekspor</h3>
            <p class="section-description">
                Export laporan langsung ke Excel atau PDF sesuai jenis laporan yang dibutuhkan.
            </p>
        </div>

        <div class="mt-6 grid gap-3 md:grid-cols-2 xl:grid-cols-3">
            <a href="<?php echo e(route('reports.export.excel', 'stocks')); ?>" class="btn-primary w-full">Export Excel Stok</a>
            <a href="<?php echo e(route('reports.export.excel', 'sales')); ?>" class="btn-secondary w-full">Export Excel Penjualan</a>
            <a href="<?php echo e(route('reports.export.excel', 'purchases')); ?>" class="btn-secondary w-full">Export Excel Pembelian</a>

            <a href="<?php echo e(route('reports.export.pdf', 'stocks')); ?>" class="btn-secondary w-full">Export PDF Stok</a>
            <a href="<?php echo e(route('reports.export.pdf', 'sales')); ?>" class="btn-secondary w-full">Export PDF Penjualan</a>
            <a href="<?php echo e(route('reports.export.pdf', 'purchases')); ?>" class="btn-secondary w-full">Export PDF Pembelian</a>
        </div>
    </section>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\keydup-erp-laravel\resources\views/reports/index.blade.php ENDPATH**/ ?>