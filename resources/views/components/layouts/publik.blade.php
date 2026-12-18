<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Buku Tamu Digital · PCJL Site BGP' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-slate-50 text-slate-900 selection:bg-teal-100 selection:text-teal-950">
    {{-- Header Publik --}}
    <header class="public-header no-print sticky top-0 z-30 backdrop-blur-md">
        <div class="mx-auto flex max-w-4xl items-center justify-between gap-2 px-3.5 py-3 sm:px-6 sm:py-3.5">
            <a href="{{ route('pendaftaran.create') }}" class="flex min-w-0 items-center gap-2.5 sm:gap-3 group">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-teal-400 text-slate-950 shadow-lg shadow-teal-950/20 transition group-hover:scale-105 sm:h-10 sm:w-10">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 6.75h.75v.75h-.75v-.75ZM6.75 16.5h.75v.75h-.75v-.75ZM16.5 6.75h.75v.75h-.75v-.75ZM13.5 13.5h.75v.75h-.75v-.75ZM13.5 19.5h.75v.75h-.75v-.75ZM19.5 13.5h.75v.75h-.75v-.75ZM19.5 19.5h.75v.75h-.75v-.75ZM16.5 16.5h.75v.75h-.75v-.75Z" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="truncate text-sm font-bold tracking-tight text-white sm:text-base">Buku Tamu Digital</div>
                    <div class="truncate text-[11px] text-slate-300 sm:text-xs">PCJL · Site BGP</div>
                </div>
            </a>

            <div class="flex shrink-0 items-center gap-2">
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.beranda') : route('petugas.beranda') }}"
                       class="inline-flex min-h-9 items-center gap-1.5 rounded-xl border border-white/15 bg-white/10 px-2.5 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-white/20 sm:px-3.5">
                        <span>Panel</span>
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="inline-flex min-h-9 items-center gap-1.5 rounded-xl border border-white/15 bg-white/10 px-2.5 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-white/20 sm:px-3.5">
                        <svg class="h-4 w-4 shrink-0 text-teal-200" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1 1 21.75 8.25Z" />
                        </svg>
                        <span class="hidden sm:inline">Portal Petugas</span>
                        <span class="sm:hidden">Petugas</span>
                    </a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="flex-1">
        <div class="mx-auto max-w-4xl px-3.5 py-4 sm:px-6 sm:py-9">
            <x-flash />
            <div class="page-enter">{{ $slot }}</div>
        </div>
    </main>

    {{-- Footer --}}
    <footer class="no-print border-t border-slate-200/70 bg-white py-5 text-center text-xs text-slate-500">
        <div class="mx-auto max-w-4xl px-4">
            Sistem Informasi Buku Tamu Digital Terintegrasi Berbasis QR Code · PCJL Site BGP
        </div>
    </footer>
</body>
</html>
