<?php ($title = 'Dashboard'); ?>
<?php ($subtitle = 'Ringkasan performa operasional, stok, dan transaksi terbaru.'); ?>


<?php $__env->startSection('content'); ?>
<div class="hero-card">
    <div class="relative z-10 flex flex-col gap-8 xl:flex-row xl:items-end xl:justify-between">
        <div class="max-w-3xl">
            <div class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/10 px-3 py-1.5 text-xs font-semibold uppercase tracking-[0.18em] text-slate-100">
                Monitoring Operasional
            </div>
            <h3 class="mt-5 text-3xl font-semibold tracking-tight sm:text-4xl">Pantau kondisi bisnis hari ini dari satu dashboard yang lebih fokus.</h3>
            <p class="mt-4 max-w-2xl text-sm leading-7 text-slate-200">
                Lihat performa penjualan dan pembelian, identifikasi stok menipis lebih cepat, dan pantau transaksi terbaru tanpa berpindah-pindah halaman.
            </p>

            <div class="mt-6 flex flex-wrap gap-3">
                <span class="summary-chip">Statistik ringkas</span>
                <span class="summary-chip">Visual tren 7 hari</span>
                <span class="summary-chip">Transaksi terbaru</span>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:min-w-[360px]">
            <div class="rounded-[24px] border border-white/12 bg-white/10 p-5 backdrop-blur-sm">
                <p class="text-xs uppercase tracking-[0.18em] text-slate-300">Stok menipis</p>
                <p class="mt-3 text-3xl font-semibold text-white"><?php echo e($lowStocks->count()); ?></p>
                <p class="mt-2 text-sm text-slate-200">Item perlu perhatian lebih dekat.</p>
            </div>
            <div class="rounded-[24px] border border-white/12 bg-white/10 p-5 backdrop-blur-sm">
                <p class="text-xs uppercase tracking-[0.18em] text-slate-300">Total transaksi</p>
                <p class="mt-3 text-3xl font-semibold text-white"><?php echo e($latestSales->count() + $latestPurchases->count()); ?></p>
                <p class="mt-2 text-sm text-slate-200">Ringkasan data terbaru yang tampil saat ini.</p>
            </div>
        </div>
    </div>
</div>

<div class="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
    <article class="stat-card">
        <div class="flex items-start justify-between gap-4">
            <div>
                <p class="stat-card__label">Total Item</p>
                <p class="stat-card__value"><?php echo e(number_format($totalItems, 0, ',', '.')); ?></p>
                <p class="stat-card__meta">Master item aktif yang tercatat di sistem.</p>
            </div>
            <div class="stat-card__icon">
                <svg viewBox="0 0 24 24" fill="none" class="stroke-current" stroke-width="1.8">
                    <path d="M4 8.5L12 4l8 4.5-8 4.5L4 8.5zM4 8.5V16l8 4.5 8-4.5V8.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
        </div>
    </article>

    <article class="stat-card">
        <div class="flex items-start justify-between gap-4">
            <div>
                <p class="stat-card__label">Total Stok</p>
                <p class="stat-card__value"><?php echo e(number_format($totalStock, 0, ',', '.')); ?></p>
                <p class="stat-card__meta">Akumulasi stok yang tersedia saat ini.</p>
            </div>
            <div class="stat-card__icon">
                <svg viewBox="0 0 24 24" fill="none" class="stroke-current" stroke-width="1.8">
                    <path d="M5 7h14M5 12h14M5 17h8M4 4h16v16H4z" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
        </div>
    </article>

    <article class="stat-card">
        <div class="flex items-start justify-between gap-4">
            <div>
                <p class="stat-card__label">Penjualan Hari Ini</p>
                <p class="stat-card__value">Rp <?php echo e(number_format($todaySales, 0, ',', '.')); ?></p>
                <p class="stat-card__meta">Nilai transaksi penjualan pada hari berjalan.</p>
            </div>
            <div class="stat-card__icon">
                <svg viewBox="0 0 24 24" fill="none" class="stroke-current" stroke-width="1.8">
                    <path d="M5 6.5h14M8 10.5h8M7 17.5h10a1 1 0 001-1v-5a1 1 0 00-1-1H7a1 1 0 00-1 1v5a1 1 0 001 1z" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
        </div>
    </article>

    <article class="stat-card">
        <div class="flex items-start justify-between gap-4">
            <div>
                <p class="stat-card__label">Pembelian Hari Ini</p>
                <p class="stat-card__value">Rp <?php echo e(number_format($todayPurchases, 0, ',', '.')); ?></p>
                <p class="stat-card__meta">Total pembelian yang masuk hari ini.</p>
            </div>
            <div class="stat-card__icon">
                <svg viewBox="0 0 24 24" fill="none" class="stroke-current" stroke-width="1.8">
                    <path d="M6 7h12M6 12h12M6 17h7M5 4h14a1 1 0 011 1v14H4V5a1 1 0 011-1z" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
        </div>
    </article>
</div>

<div class="grid gap-6 xl:grid-cols-[minmax(0,1.75fr),minmax(320px,1fr)]">
    <section class="table-wrap">
        <div class="section-header">
            <div>
                <h3 class="section-title">Grafik penjualan & pembelian</h3>
                <p class="section-description">Pergerakan nominal transaksi selama 7 hari terakhir.</p>
            </div>
            <span class="badge badge-info">7 Hari Terakhir</span>
        </div>
        <div class="p-5 sm:p-6">
            <div class="chart-box">
                <canvas id="summaryChart"></canvas>
            </div>
        </div>
    </section>

    <section class="card p-6">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h3 class="section-title">Stok menipis</h3>
                <p class="section-description">Item yang mendekati atau sudah menyentuh batas minimum.</p>
            </div>
            <span class="badge badge-warning"><?php echo e($lowStocks->count()); ?> item</span>
        </div>

        <div class="mt-5 space-y-3">
            <?php $__empty_1 = true; $__currentLoopData = $lowStocks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="list-tile">
                    <div class="min-w-0">
                        <p class="truncate font-semibold text-slate-900"><?php echo e($row->item->name); ?></p>
                        <p class="mt-1 text-xs text-slate-500"><?php echo e($row->item->item_code); ?></p>
                    </div>
                    <span class="badge badge-warning"><?php echo e(number_format($row->current_stock, 0, ',', '.')); ?> stok</span>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="empty-state">
                    <div class="empty-state__icon">
                        <svg viewBox="0 0 24 24" fill="none" class="h-6 w-6 stroke-current" stroke-width="1.8">
                            <path d="M5 12l5 5L20 7" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-slate-900">Belum ada item dengan stok menipis</p>
                        <p class="mt-1 text-sm text-slate-500">Kondisi stok saat ini masih berada di atas batas minimum.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
</div>

<div class="grid gap-6 lg:grid-cols-2">
    <section class="table-wrap">
        <div class="section-header">
            <div>
                <h3 class="section-title">Transaksi penjualan terbaru</h3>
                <p class="section-description">Daftar penjualan terakhir yang baru masuk ke sistem.</p>
            </div>
            <span class="badge badge-neutral"><?php echo e($latestSales->count()); ?> data</span>
        </div>

        <div class="table-scroll">
            <table class="table">
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $latestSales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td>
                                <p class="table-cell-title"><?php echo e($row->invoice_number); ?></p>
                                <p class="table-cell-subtitle">Penjualan terbaru</p>
                            </td>
                            <td><?php echo e($row->sale_date?->format('d/m/Y')); ?></td>
                            <td class="font-semibold text-slate-900">Rp <?php echo e(number_format($row->total_amount, 0, ',', '.')); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="3" class="table-empty">Belum ada data penjualan terbaru.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="table-wrap">
        <div class="section-header">
            <div>
                <h3 class="section-title">Transaksi pembelian terbaru</h3>
                <p class="section-description">Ringkasan pembelian terakhir yang terekam di sistem.</p>
            </div>
            <span class="badge badge-neutral"><?php echo e($latestPurchases->count()); ?> data</span>
        </div>

        <div class="table-scroll">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nomor</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $latestPurchases; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td>
                                <p class="table-cell-title"><?php echo e($row->purchase_number); ?></p>
                                <p class="table-cell-subtitle">Pembelian terbaru</p>
                            </td>
                            <td><?php echo e($row->purchase_date?->format('d/m/Y')); ?></td>
                            <td class="font-semibold text-slate-900">Rp <?php echo e(number_format($row->total_amount, 0, ',', '.')); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="3" class="table-empty">Belum ada data pembelian terbaru.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const chartElement = document.getElementById('summaryChart');

        if (!chartElement) {
            return;
        }

        new Chart(chartElement, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($salesChart['labels'], 15, 512) ?>,
                datasets: [
                    {
                        label: 'Penjualan',
                        data: <?php echo json_encode($salesChart['values'], 15, 512) ?>,
                        borderColor: '#4338ca',
                        backgroundColor: 'rgba(67, 56, 202, 0.10)',
                        pointBackgroundColor: '#4338ca',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        borderWidth: 3,
                        tension: 0.38,
                        fill: true
                    },
                    {
                        label: 'Pembelian',
                        data: <?php echo json_encode($purchaseChart['values'], 15, 512) ?>,
                        borderColor: '#059669',
                        backgroundColor: 'rgba(5, 150, 105, 0.08)',
                        pointBackgroundColor: '#059669',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        borderWidth: 3,
                        tension: 0.38,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            boxWidth: 10,
                            color: '#475569',
                            padding: 20,
                            font: {
                                size: 12,
                                weight: 600,
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        titleColor: '#ffffff',
                        bodyColor: '#e2e8f0',
                        padding: 12,
                        displayColors: true,
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': Rp ' + new Intl.NumberFormat('id-ID').format(context.raw || 0);
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#64748b'
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(148, 163, 184, 0.18)'
                        },
                        ticks: {
                            color: '#64748b',
                            callback: function(value) {
                                return 'Rp ' + new Intl.NumberFormat('id-ID', {
                                    notation: 'compact',
                                    compactDisplay: 'short'
                                }).format(value);
                            }
                        }
                    }
                }
            }
        });
    });
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\keydup-erp-laravel\resources\views/dashboard/index.blade.php ENDPATH**/ ?>