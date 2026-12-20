<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Akses Dibatasi · Buku Tamu Digital PetroChina</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-petrochina.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex items-center justify-center px-4 py-8">
    <div class="glass-panel w-full max-w-md overflow-hidden rounded-3xl text-center">
        <div class="glass-dark relative overflow-hidden px-6 py-7 text-white">
            <div class="absolute -right-8 -top-10 h-32 w-32 rounded-full bg-rose-500/25 blur-3xl"></div>
            <div class="relative mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-rose-500/20 text-rose-300 ring-1 ring-inset ring-rose-400/30">
                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                </svg>
            </div>
            <p class="relative mt-3 text-xs font-bold uppercase tracking-[.16em] text-amber-300">Error 403 · Akses Ditolak</p>
            <div class="relative mt-3 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1 text-[11px] font-medium text-slate-200">
                <x-brand-logo size="xs" />
                <span>PetroChina · Site BGP</span>
            </div>
        </div>

        <div class="p-6 sm:p-8">
            <h1 class="text-xl font-bold text-slate-900">Anda Tidak Memiliki Hak Akses</h1>
            <p class="mt-2 text-sm leading-relaxed text-slate-600">
                {{ $exception->getMessage() ?: 'Halaman ini dibatasi berdasarkan peran atau pos tugas Anda.' }}
            </p>
            <div class="mt-6 flex flex-col gap-2.5 sm:flex-row sm:justify-center">
                <button type="button" onclick="window.history.back()"
                        class="inline-flex min-h-[44px] items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                    &larr; Kembali
                </button>
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.beranda') : route('petugas.beranda') }}"
                       class="inline-flex min-h-[44px] items-center justify-center rounded-xl bg-red-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-red-800">
                        Ke Beranda
                    </a>
                @else
                    <a href="{{ route('pendaftaran.create') }}"
                       class="inline-flex min-h-[44px] items-center justify-center rounded-xl bg-red-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-red-800">
                        Halaman Pendaftaran
                    </a>
                @endauth
            </div>
        </div>
    </div>
</body>
</html>
