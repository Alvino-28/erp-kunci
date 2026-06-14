<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($title ?? 'ERP Duplikat Kunci'); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <script defer src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="min-h-screen bg-slate-100 text-slate-800 antialiased">
    <?php
    $user = auth()->user();
    $userName = $user->name ?? 'User';
    $userRole = $user->role->value ?? $user->role ?? 'Pengguna';
    $pageTitle = $title ?? 'Dashboard';
    $pageSubtitle = $subtitle ?? 'Ringkasan operasional harian';
    ?>

    <div
        class="relative min-h-screen overflow-hidden"
        x-data="{ sidebarOpen: false }">
        <div class="pointer-events-none absolute inset-0 overflow-hidden">
            <div class="absolute -left-24 top-0 h-72 w-72 rounded-full bg-indigo-200/40 blur-3xl"></div>
            <div class="absolute right-0 top-0 h-96 w-96 rounded-full bg-sky-100/70 blur-3xl"></div>
            <div class="absolute bottom-0 left-1/3 h-80 w-80 rounded-full bg-emerald-100/60 blur-3xl"></div>
        </div>

        <div
            x-cloak
            x-show="sidebarOpen"
            x-transition.opacity
            @click="sidebarOpen = false"
            class="fixed inset-0 z-40 bg-slate-950/50 backdrop-blur-sm lg:hidden"></div>

        <div class="relative min-h-screen">
            <aside
                :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
                class="fixed inset-y-0 left-0 z-50 flex w-[292px] max-w-[88vw] flex-col border-r border-white/10 bg-slate-950 text-slate-200 shadow-2xl transition-transform duration-300 ease-out lg:translate-x-0">
                <div class="absolute inset-x-0 top-0 h-36 bg-gradient-to-br from-indigo-600/20 via-sky-500/10 to-emerald-500/10"></div>

                <div class="relative flex h-full flex-col">
                    <div class="flex items-start justify-between gap-3 px-5 pb-5 pt-6">
                        <div class="flex items-center gap-3">
                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-500 via-sky-500 to-cyan-400 text-base font-bold text-white shadow-lg shadow-indigo-950/30">
                                K
                            </div>

                            <div class="min-w-0">
                                <p class="truncate text-[11px] font-semibold uppercase tracking-[0.28em] text-slate-400">
                                    Internal ERP
                                </p>
                                <h1 class="truncate text-base font-semibold text-white">
                                    ERP Kunci
                                </h1>
                                <p class="truncate text-xs text-slate-400">
                                    Sistem operasional duplikat kunci
                                </p>
                            </div>
                        </div>

                        <button
                            type="button"
                            @click="sidebarOpen = false"
                            class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-slate-300 transition hover:bg-white/10 hover:text-white lg:hidden"
                            aria-label="Tutup sidebar">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <div class="px-5">
                        <div class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 shadow-inner shadow-black/10">
                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <p class="text-[11px] uppercase tracking-[0.24em] text-slate-400">Workspace</p>
                                    <p class="mt-1 text-sm font-medium text-slate-100">Operasional Harian</p>
                                </div>
                                <span class="inline-flex items-center rounded-full border border-emerald-400/20 bg-emerald-400/10 px-2.5 py-1 text-[11px] font-semibold text-emerald-300">
                                    Aktif
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 flex-1 overflow-y-auto px-4 pb-6">
                        <div class="space-y-6">
                            <div>
                                <p class="px-3 text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-500">Overview</p>
                                <nav class="mt-3 space-y-1.5">
                                    <a
                                        href="<?php echo e(route('dashboard')); ?>"
                                        class="<?php echo e(request()->routeIs('dashboard') ? 'bg-white text-slate-950 shadow-lg shadow-slate-950/20' : 'text-slate-300 hover:bg-white/8 hover:text-white'); ?> group flex items-center gap-3 rounded-2xl px-3.5 py-3 text-sm font-medium transition">
                                        <span class="<?php echo e(request()->routeIs('dashboard') ? 'bg-slate-100 text-slate-900' : 'bg-white/8 text-slate-400 group-hover:bg-white/10 group-hover:text-white'); ?> flex h-9 w-9 items-center justify-center rounded-xl transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V21a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1v-10.5Z" />
                                            </svg>
                                        </span>
                                        <span class="truncate">Dashboard</span>
                                    </a>
                                </nav>
                            </div>

                            <div>
                                <p class="px-3 text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-500">Master Data</p>
                                <nav class="mt-3 space-y-1.5">
                                    <?php if(Route::has('categories.index')): ?>
                                    <a
                                        href="<?php echo e(route('categories.index')); ?>"
                                        class="<?php echo e(request()->routeIs('categories.*') ? 'bg-white text-slate-950 shadow-lg shadow-slate-950/20' : 'text-slate-300 hover:bg-white/8 hover:text-white'); ?> group flex items-center gap-3 rounded-2xl px-3.5 py-3 text-sm font-medium transition">
                                        <span class="<?php echo e(request()->routeIs('categories.*') ? 'bg-slate-100 text-slate-900' : 'bg-white/8 text-slate-400 group-hover:bg-white/10 group-hover:text-white'); ?> flex h-9 w-9 items-center justify-center rounded-xl transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 7a2 2 0 0 1 2-2h4l2 2h6a2 2 0 0 1 2 2v1H4V7Zm0 3h16v7a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-7Z" />
                                            </svg>
                                        </span>
                                        <span class="truncate">Kategori</span>
                                    </a>
                                    <?php endif; ?>

                                    <?php if(Route::has('sub-categories.index')): ?>
                                    <a
                                        href="<?php echo e(route('sub-categories.index')); ?>"
                                        class="<?php echo e(request()->routeIs('sub-categories.*') ? 'bg-white text-slate-950 shadow-lg shadow-slate-950/20' : 'text-slate-300 hover:bg-white/8 hover:text-white'); ?> group flex items-center gap-3 rounded-2xl px-3.5 py-3 text-sm font-medium transition">
                                        <span class="<?php echo e(request()->routeIs('sub-categories.*') ? 'bg-slate-100 text-slate-900' : 'bg-white/8 text-slate-400 group-hover:bg-white/10 group-hover:text-white'); ?> flex h-9 w-9 items-center justify-center rounded-xl transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M7 12h10M10 18h4" />
                                            </svg>
                                        </span>
                                        <span class="truncate">Sub Kategori</span>
                                    </a>
                                    <?php endif; ?>

                                    <?php if(Route::has('suppliers.index')): ?>
                                    <a
                                        href="<?php echo e(route('suppliers.index')); ?>"
                                        class="<?php echo e(request()->routeIs('suppliers.*') ? 'bg-white text-slate-950 shadow-lg shadow-slate-950/20' : 'text-slate-300 hover:bg-white/8 hover:text-white'); ?> group flex items-center gap-3 rounded-2xl px-3.5 py-3 text-sm font-medium transition">
                                        <span class="<?php echo e(request()->routeIs('suppliers.*') ? 'bg-slate-100 text-slate-900' : 'bg-white/8 text-slate-400 group-hover:bg-white/10 group-hover:text-white'); ?> flex h-9 w-9 items-center justify-center rounded-xl transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5 12 3l9 4.5v9L12 21l-9-4.5v-9Z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5 12 12l9-4.5" />
                                            </svg>
                                        </span>
                                        <span class="truncate">Supplier</span>
                                    </a>
                                    <?php endif; ?>

                                    <a
                                        href="<?php echo e(route('items.index')); ?>"
                                        class="<?php echo e(request()->routeIs('items.*') ? 'bg-white text-slate-950 shadow-lg shadow-slate-950/20' : 'text-slate-300 hover:bg-white/8 hover:text-white'); ?> group flex items-center gap-3 rounded-2xl px-3.5 py-3 text-sm font-medium transition">
                                        <span class="<?php echo e(request()->routeIs('items.*') ? 'bg-slate-100 text-slate-900' : 'bg-white/8 text-slate-400 group-hover:bg-white/10 group-hover:text-white'); ?> flex h-9 w-9 items-center justify-center rounded-xl transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7 12 3 4 7m16 0-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                            </svg>
                                        </span>
                                        <span class="truncate">Items</span>
                                    </a>

                                    <a
                                        href="<?php echo e(route('inventory.index')); ?>"
                                        class="<?php echo e(request()->routeIs('inventory.*') ? 'bg-white text-slate-950 shadow-lg shadow-slate-950/20' : 'text-slate-300 hover:bg-white/8 hover:text-white'); ?> group flex items-center gap-3 rounded-2xl px-3.5 py-3 text-sm font-medium transition">
                                        <span class="<?php echo e(request()->routeIs('inventory.*') ? 'bg-slate-100 text-slate-900' : 'bg-white/8 text-slate-400 group-hover:bg-white/10 group-hover:text-white'); ?> flex h-9 w-9 items-center justify-center rounded-xl transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 19h16M6.5 16V9m5 7V5m5 11v-8" />
                                            </svg>
                                        </span>
                                        <span class="truncate">Inventory</span>
                                    </a>
                                </nav>
                            </div>

                            <div>
                                <p class="px-3 text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-500">Transaksi & Laporan</p>
                                <nav class="mt-3 space-y-1.5">
                                    <a
                                        href="<?php echo e(route('sales.index')); ?>"
                                        class="<?php echo e(request()->routeIs('sales.*') ? 'bg-white text-slate-950 shadow-lg shadow-slate-950/20' : 'text-slate-300 hover:bg-white/8 hover:text-white'); ?> group flex items-center gap-3 rounded-2xl px-3.5 py-3 text-sm font-medium transition">
                                        <span class="<?php echo e(request()->routeIs('sales.*') ? 'bg-slate-100 text-slate-900' : 'bg-white/8 text-slate-400 group-hover:bg-white/10 group-hover:text-white'); ?> flex h-9 w-9 items-center justify-center rounded-xl transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 17l5-5 4 4 7-8" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M14 8h6v6" />
                                            </svg>
                                        </span>
                                        <span class="truncate">Sales</span>
                                    </a>

                                    <a
                                        href="<?php echo e(route('purchases.index')); ?>"
                                        class="<?php echo e(request()->routeIs('purchases.*') ? 'bg-white text-slate-950 shadow-lg shadow-slate-950/20' : 'text-slate-300 hover:bg-white/8 hover:text-white'); ?> group flex items-center gap-3 rounded-2xl px-3.5 py-3 text-sm font-medium transition">
                                        <span class="<?php echo e(request()->routeIs('purchases.*') ? 'bg-slate-100 text-slate-900' : 'bg-white/8 text-slate-400 group-hover:bg-white/10 group-hover:text-white'); ?> flex h-9 w-9 items-center justify-center rounded-xl transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M7 11h10M8 15h8M10 19h4" />
                                            </svg>
                                        </span>
                                        <span class="truncate">Purchases</span>
                                    </a>

                                    <a
                                        href="<?php echo e(route('reports.index')); ?>"
                                        class="<?php echo e(request()->routeIs('reports.*') ? 'bg-white text-slate-950 shadow-lg shadow-slate-950/20' : 'text-slate-300 hover:bg-white/8 hover:text-white'); ?> group flex items-center gap-3 rounded-2xl px-3.5 py-3 text-sm font-medium transition">
                                        <span class="<?php echo e(request()->routeIs('reports.*') ? 'bg-slate-100 text-slate-900' : 'bg-white/8 text-slate-400 group-hover:bg-white/10 group-hover:text-white'); ?> flex h-9 w-9 items-center justify-center rounded-xl transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 3v18M12 7v14M17 11v10" />
                                            </svg>
                                        </span>
                                        <span class="truncate">Reports</span>
                                    </a>
                                </nav>
                            </div>

                            <?php if($user?->isAdmin()): ?>
                            <div>
                                <p class="px-3 text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-500">Sistem</p>
                                <nav class="mt-3 space-y-1.5">
                                    <a
                                        href="<?php echo e(route('users.index')); ?>"
                                        class="<?php echo e(request()->routeIs('users.*') ? 'bg-white text-slate-950 shadow-lg shadow-slate-950/20' : 'text-slate-300 hover:bg-white/8 hover:text-white'); ?> group flex items-center gap-3 rounded-2xl px-3.5 py-3 text-sm font-medium transition">
                                        <span class="<?php echo e(request()->routeIs('users.*') ? 'bg-slate-100 text-slate-900' : 'bg-white/8 text-slate-400 group-hover:bg-white/10 group-hover:text-white'); ?> flex h-9 w-9 items-center justify-center rounded-xl transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2" />
                                                <circle cx="9" cy="7" r="4" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M23 21v-2a4 4 0 0 0-3-3.87" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 3.13a4 4 0 0 1 0 7.75" />
                                            </svg>
                                        </span>
                                        <span class="truncate">Users</span>
                                    </a>
                                </nav>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="border-t border-white/10 p-4">
                        <div class="rounded-3xl border border-white/10 bg-white/5 p-4 shadow-inner shadow-black/10">
                            <div class="flex items-start gap-3">
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-slate-100 to-slate-300 text-base font-bold text-slate-900">
                                    <?php echo e(\Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($userName, 0, 1))); ?>

                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-white"><?php echo e($userName); ?></p>
                                    <p class="mt-1 truncate text-xs text-slate-400"><?php echo e($userRole); ?></p>
                                </div>
                            </div>

                            <form action="<?php echo e(route('logout')); ?>" method="POST" class="mt-4">
                                <?php echo csrf_field(); ?>
                                <button
                                    type="submit"
                                    class="inline-flex w-full items-center justify-center gap-2 rounded-2xl border border-white/10 bg-white/8 px-4 py-2.5 text-sm font-semibold text-slate-100 transition hover:bg-white/12">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m16 17 5-5-5-5" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 12H9" />
                                    </svg>
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </aside>

            <div class="min-h-screen min-w-0 lg:ml-[292px]">
                <header class="sticky top-0 z-30 border-b border-slate-200/70 bg-white/75 backdrop-blur-xl">
                    <div class="px-4 py-4 sm:px-6 lg:px-8">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex min-w-0 items-start gap-3">
                                <button
                                    type="button"
                                    @click="sidebarOpen = true"
                                    class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border border-slate-200 bg-white text-slate-700 shadow-sm transition hover:border-slate-300 hover:text-slate-900 lg:hidden"
                                    aria-label="Buka sidebar">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                                    </svg>
                                </button>

                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="inline-flex items-center rounded-full border border-slate-200 bg-white px-2.5 py-1 text-[11px] font-semibold uppercase tracking-[0.18em] text-slate-500 shadow-sm">
                                            ERP Internal
                                        </span>
                                        <span class="hidden text-xs text-slate-400 sm:inline">•</span>
                                        <span class="hidden text-sm text-slate-500 sm:inline">Modern operational workspace</span>
                                    </div>

                                    <h2 class="mt-3 truncate text-xl font-semibold tracking-tight text-slate-950 sm:text-2xl">
                                        <?php echo e($pageTitle); ?>

                                    </h2>
                                    <p class="mt-1 max-w-2xl text-sm text-slate-500">
                                        <?php echo e($pageSubtitle); ?>

                                    </p>
                                </div>
                            </div>

                            <div class="hidden shrink-0 items-center gap-3 lg:flex">
                                <div class="rounded-2xl border border-slate-200/80 bg-white px-4 py-3 shadow-sm">
                                    <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-slate-400">Waktu Server</p>
                                    <p class="mt-1 text-sm font-medium text-slate-700"><?php echo e(now()->translatedFormat('l, d F Y')); ?></p>
                                    <p class="text-xs text-slate-400"><?php echo e(now()->format('H:i')); ?> WIB</p>
                                </div>

                                <div class="flex items-center gap-3 rounded-2xl border border-slate-200/80 bg-white px-3 py-3 shadow-sm">
                                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-slate-900 text-sm font-bold text-white">
                                        <?php echo e(\Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($userName, 0, 1))); ?>

                                    </div>
                                    <div class="max-w-[160px]">
                                        <p class="truncate text-sm font-semibold text-slate-900"><?php echo e($userName); ?></p>
                                        <p class="truncate text-xs text-slate-500"><?php echo e($userRole); ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </header>

                <main class="relative px-4 py-5 sm:px-6 lg:px-8 lg:py-8">
                    <div class="mx-auto w-full max-w-[1600px]">
                        <?php echo $__env->make('partials.flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                        <?php echo e($slot ?? ''); ?>


                        <?php echo $__env->yieldContent('content'); ?>
                    </div>
                </main>
            </div>
        </div>
    </div>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>

</html><?php /**PATH C:\xampp\htdocs\keydup-erp-laravel\resources\views/layouts/app.blade.php ENDPATH**/ ?>