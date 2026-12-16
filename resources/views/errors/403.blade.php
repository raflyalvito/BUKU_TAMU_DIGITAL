<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Akses Dibatasi · Buku Tamu Digital PCJL</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex items-center justify-center bg-slate-50 px-4">
    <div class="max-w-md w-full rounded-2xl border border-slate-200 bg-white p-8 text-center shadow-xs">
        <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-rose-50 text-rose-600">
            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
            </svg>
        </div>
        <p class="text-xs font-bold uppercase tracking-wider text-rose-600">Error 403 · Akses Ditolak</p>
        <h1 class="mt-2 text-xl font-bold text-slate-900">Anda Tidak Memiliki Hak Akses</h1>
        <p class="mt-2 text-sm text-slate-600">
            {{ $exception->getMessage() ?: 'Halaman ini dibatasi berdasarkan peran atau pos tugas Anda.' }}
        </p>
        <div class="mt-6 flex flex-col gap-2 sm:flex-row sm:justify-center">
            @auth
                <a href="{{ auth()->user()->isAdmin() ? route('admin.beranda') : route('petugas.beranda') }}"
                   class="inline-flex items-center justify-center rounded-xl bg-teal-700 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-teal-800">
                    Kembali ke Beranda
                </a>
            @else
                <a href="{{ route('pendaftaran.create') }}"
                   class="inline-flex items-center justify-center rounded-xl bg-teal-700 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-teal-800">
                    Halaman Pendaftaran
                </a>
            @endauth
        </div>
    </div>
</body>
</html>
