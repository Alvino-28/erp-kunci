<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login ERP Duplikat Kunci</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="auth-shell min-h-screen">
    <div class="mx-auto flex min-h-screen max-w-7xl items-center px-4 py-8 sm:px-6 lg:px-8">
        <div class="grid w-full items-stretch gap-6 lg:grid-cols-[1.2fr,0.92fr]">
            <section class="auth-panel hidden overflow-hidden rounded-[34px] border border-white/10 p-8 text-white lg:flex lg:flex-col lg:justify-between xl:p-10">
                <div>
                    <div class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.24em] text-indigo-100">
                        ERP Internal
                    </div>

                    <h1 class="mt-8 max-w-2xl text-4xl font-semibold leading-tight xl:text-[3.2rem]">
                        Sistem operasional yang rapi, cepat, dan siap dipakai setiap hari.
                    </h1>

                    <p class="mt-5 max-w-2xl text-base leading-7 text-slate-200">
                        Kelola item, stok, penjualan, pembelian, supplier, laporan, dan pengguna dalam satu dashboard yang terasa profesional, stabil, dan nyaman dipakai untuk aktivitas operasional harian.
                    </p>

                    <div class="mt-8 grid gap-4 md:grid-cols-2">
                        <div class="rounded-[24px] border border-white/12 bg-white/8 p-5 backdrop-blur-sm">
                            <p class="text-xs uppercase tracking-[0.2em] text-slate-300">Kontrol operasional</p>
                            <p class="mt-3 text-lg font-semibold">Dashboard, inventory, transaksi, dan laporan tersusun lebih jelas.</p>
                        </div>
                        <div class="rounded-[24px] border border-white/12 bg-white/8 p-5 backdrop-blur-sm">
                            <p class="text-xs uppercase tracking-[0.2em] text-slate-300">Fokus pada efisiensi</p>
                            <p class="mt-3 text-lg font-semibold">Desain ringan, familiar, dan tetap menjaga flow kerja yang sudah berjalan.</p>
                        </div>
                    </div>
                </div>

                <div class="mt-10 grid gap-4 sm:grid-cols-3">
                    <div class="rounded-[24px] border border-white/12 bg-white/8 p-5">
                        <p class="text-xs uppercase tracking-[0.18em] text-slate-300">Role</p>
                        <p class="mt-3 text-2xl font-semibold">Admin & Staff</p>
                    </div>
                    <div class="rounded-[24px] border border-white/12 bg-white/8 p-5">
                        <p class="text-xs uppercase tracking-[0.18em] text-slate-300">Output</p>
                        <p class="mt-3 text-2xl font-semibold">Excel & PDF</p>
                    </div>
                    <div class="rounded-[24px] border border-white/12 bg-white/8 p-5">
                        <p class="text-xs uppercase tracking-[0.18em] text-slate-300">Flow</p>
                        <p class="mt-3 text-2xl font-semibold">CRUD stabil</p>
                    </div>
                </div>
            </section>

            <section class="mx-auto flex w-full max-w-xl items-center">
                <div class="auth-card w-full">
                    @include('partials.flash')

                    <div class="mb-8 text-center">
                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-[22px] bg-slate-950 text-xl font-bold text-white shadow-lg shadow-slate-900/15">
                            K
                        </div>
                        <h2 class="mt-5 text-3xl font-semibold tracking-tight text-slate-950">Masuk ke sistem ERP</h2>
                        <p class="mt-2 text-sm leading-6 text-slate-500">
                            Gunakan akun yang sudah tersedia untuk mengakses dashboard operasional.
                        </p>
                    </div>

                    <div class="mb-6 grid gap-3 sm:grid-cols-2">
                        <div class="kpi-inline">
                            <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-700">
                                <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5 stroke-current" stroke-width="1.8">
                                    <path d="M12 7v5l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <div>
                                <p class="kpi-inline__label">Akses cepat</p>
                                <p class="kpi-inline__value">Login ringan</p>
                            </div>
                        </div>

                        <div class="kpi-inline">
                            <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-700">
                                <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5 stroke-current" stroke-width="1.8">
                                    <path d="M12 11c1.657 0 3-1.567 3-3.5S13.657 4 12 4 9 5.567 9 7.5 10.343 11 12 11zm-6 8a6 6 0 1112 0H6z" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <div>
                                <p class="kpi-inline__label">Role terpisah</p>
                                <p class="kpi-inline__value">Admin / Staff</p>
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
                        @csrf

                        <div>
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="input" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="username" required>
                        </div>

                        <div>
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="input" placeholder="Masukkan password" autocomplete="current-password" required>
                        </div>

                        <button class="btn-primary w-full">Masuk ke Dashboard</button>
                    </form>

                    <div class="mt-6 rounded-[24px] border border-slate-200 bg-slate-50/90 p-5">
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Akun demo</p>
                        <div class="mt-3 space-y-2 text-sm text-slate-600">
                            <p><span class="font-semibold text-slate-900">Admin</span> · admin@keydup.test / password</p>
                            <p><span class="font-semibold text-slate-900">Staff</span> · staff@keydup.test / password</p>
                        </div>
                    </div>

                    <p class="mt-6 text-center text-xs leading-6 text-slate-500">
                        Tampilan diperbarui untuk menghadirkan pengalaman ERP internal yang lebih modern, fokus, dan profesional.
                    </p>
                </div>
            </section>
        </div>
    </div>
</body>
</html>
