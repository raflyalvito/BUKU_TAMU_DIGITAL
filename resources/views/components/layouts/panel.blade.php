@props(['title' => 'Panel Sistem'])

@php
    $user = auth()->user();
    $isAdmin = $user->isAdmin();
    $isAreaOps = $user->isPetugasAreaOperasional();
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} · Buku Tamu Digital PCJL</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
    <div class="flex min-h-screen">
        {{-- Desktop Sidebar --}}
        <aside class="no-print hidden lg:flex lg:w-64 lg:flex-col lg:fixed lg:inset-y-0 border-r border-slate-200 bg-white">
            <div class="flex h-16 items-center gap-3 border-b border-slate-100 px-5">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-teal-700 text-white shadow-xs">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 13.5h.75v.75h-.75v-.75ZM16.5 16.5h.75v.75h-.75v-.75ZM19.5 13.5h.75v.75h-.75v-.75ZM13.5 19.5h.75v.75h-.75v-.75ZM19.5 19.5h.75v.75h-.75v-.75Z" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="truncate text-sm font-bold text-slate-900">Buku Tamu QR</div>
                    <div class="truncate text-[11px] font-medium text-slate-500">PCJL · Site BGP</div>
                </div>
            </div>

            <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4">
                @if ($isAdmin)
                    <div class="px-3 pb-1 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Administrator</div>
                    <a href="{{ route('admin.beranda') }}" class="{{ request()->routeIs('admin.beranda') ? 'bg-teal-50 text-teal-800 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }} flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm transition">
                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" /></svg>
                        <span>Beranda Rekap</span>
                    </a>
                    <a href="{{ route('admin.laporan') }}" class="{{ request()->routeIs('admin.laporan*', 'admin.kunjungan.*') ? 'bg-teal-50 text-teal-800 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }} flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm transition">
                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" /></svg>
                        <span>Laporan & Riwayat</span>
                    </a>
                    <a href="{{ route('admin.pengguna.index') }}" class="{{ request()->routeIs('admin.pengguna.*') ? 'bg-teal-50 text-teal-800 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }} flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm transition">
                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" /></svg>
                        <span>Kelola Pengguna</span>
                    </a>
                    <a href="{{ route('admin.pos.index') }}" class="{{ request()->routeIs('admin.pos.*') ? 'bg-teal-50 text-teal-800 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }} flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm transition">
                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" /></svg>
                        <span>Kelola Pos</span>
                    </a>
                @else
                    <div class="px-3 pb-1 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Portal Petugas</div>
                    <a href="{{ route('petugas.beranda') }}" class="{{ request()->routeIs('petugas.beranda') ? 'bg-teal-50 text-teal-800 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }} flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm transition">
                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" /></svg>
                        <span>Beranda Hari Ini</span>
                    </a>
                    <a href="{{ route('petugas.pindai') }}" class="{{ request()->routeIs('petugas.pindai*') ? 'bg-teal-700 text-white font-semibold shadow-xs' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }} flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm transition">
                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z" /></svg>
                        <span>Pindai QR</span>
                    </a>
                    <a href="{{ route('petugas.tamu') }}" class="{{ request()->routeIs('petugas.tamu', 'petugas.kunjungan.*') ? 'bg-teal-50 text-teal-800 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }} flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm transition">
                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" /></svg>
                        <span>Daftar Tamu</span>
                    </a>
                    <a href="{{ route('petugas.riwayat') }}" class="{{ request()->routeIs('petugas.riwayat') ? 'bg-teal-50 text-teal-800 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }} flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm transition">
                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                        <span>Riwayat Kunjungan</span>
                    </a>
                @endif

                <div class="pt-4 mt-4 border-t border-slate-100">
                    <a href="{{ route('pendaftaran.create') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm text-slate-600 transition hover:bg-slate-50 hover:text-slate-900">
                        <svg class="h-5 w-5 shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" /></svg>
                        <span>Formulir Tamu Publik</span>
                    </a>
                </div>
            </nav>

            <div class="border-t border-slate-200 p-4">
                <div class="mb-3 rounded-xl bg-slate-50 px-3 py-2.5">
                    <div class="truncate text-sm font-semibold text-slate-900">{{ $user->nama }}</div>
                    <div class="truncate text-xs text-slate-500">{{ $user->labelPeran() }}</div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-rose-50 hover:border-rose-200 hover:text-rose-700">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" /></svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Content Area --}}
        <div class="flex flex-1 flex-col lg:pl-64 pb-20 lg:pb-0">
            {{-- Top Header (Mobile & Desktop Context) --}}
            <header class="no-print sticky top-0 z-20 flex h-16 items-center justify-between border-b border-slate-200/80 bg-white/90 px-4 backdrop-blur-md sm:px-6">
                <div class="flex items-center gap-3">
                    <button type="button" onclick="document.getElementById('mobile-drawer').classList.toggle('hidden')"
                            class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-700 lg:hidden"
                            aria-label="Buka menu">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>
                    <div>
                        <h1 class="text-base font-bold text-slate-900 sm:text-lg">{{ $title }}</h1>
                        <p class="text-xs text-slate-500 lg:hidden">{{ $user->nama }} · {{ $user->labelPeran() }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    @if (! $isAdmin && !request()->routeIs('petugas.pindai*'))
                        <a href="{{ route('petugas.pindai') }}"
                           class="inline-flex items-center gap-1.5 rounded-xl bg-teal-700 px-3.5 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-teal-800">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5Z" /></svg>
                            <span>Pindai QR</span>
                        </a>
                    @endif
                    <span class="hidden sm:inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-medium text-slate-600">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                        {{ $user->labelPeran() }}
                    </span>
                </div>
            </header>

            {{-- Mobile Slide-Over Menu --}}
            <div id="mobile-drawer" class="no-print fixed inset-0 z-40 hidden lg:hidden">
                <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs" onclick="document.getElementById('mobile-drawer').classList.add('hidden')"></div>
                <div class="fixed inset-y-0 left-0 flex w-72 flex-col bg-white shadow-xl">
                    <div class="flex h-16 items-center justify-between border-b border-slate-100 px-5">
                        <span class="text-sm font-bold text-slate-900">Buku Tamu QR · PCJL</span>
                        <button type="button" onclick="document.getElementById('mobile-drawer').classList.add('hidden')" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                        </button>
                    </div>
                    <nav class="flex-1 space-y-1 overflow-y-auto p-4">
                        @if ($isAdmin)
                            <a href="{{ route('admin.beranda') }}" class="block rounded-xl px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.beranda') ? 'bg-teal-50 text-teal-800' : 'text-slate-700' }}">Beranda Rekap</a>
                            <a href="{{ route('admin.laporan') }}" class="block rounded-xl px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.laporan*', 'admin.kunjungan.*') ? 'bg-teal-50 text-teal-800' : 'text-slate-700' }}">Laporan & Riwayat</a>
                            <a href="{{ route('admin.pengguna.index') }}" class="block rounded-xl px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.pengguna.*') ? 'bg-teal-50 text-teal-800' : 'text-slate-700' }}">Kelola Pengguna</a>
                            <a href="{{ route('admin.pos.index') }}" class="block rounded-xl px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.pos.*') ? 'bg-teal-50 text-teal-800' : 'text-slate-700' }}">Kelola Pos</a>
                        @else
                            <a href="{{ route('petugas.beranda') }}" class="block rounded-xl px-3 py-2.5 text-sm font-medium {{ request()->routeIs('petugas.beranda') ? 'bg-teal-50 text-teal-800' : 'text-slate-700' }}">Beranda Hari Ini</a>
                            <a href="{{ route('petugas.pindai') }}" class="block rounded-xl px-3 py-2.5 text-sm font-medium {{ request()->routeIs('petugas.pindai*') ? 'bg-teal-50 text-teal-800' : 'text-slate-700' }}">Pindai QR</a>
                            <a href="{{ route('petugas.tamu') }}" class="block rounded-xl px-3 py-2.5 text-sm font-medium {{ request()->routeIs('petugas.tamu') ? 'bg-teal-50 text-teal-800' : 'text-slate-700' }}">Daftar Tamu</a>
                            <a href="{{ route('petugas.riwayat') }}" class="block rounded-xl px-3 py-2.5 text-sm font-medium {{ request()->routeIs('petugas.riwayat') ? 'bg-teal-50 text-teal-800' : 'text-slate-700' }}">Riwayat Kunjungan</a>
                        @endif
                        <a href="{{ route('pendaftaran.create') }}" class="mt-3 block border-t border-slate-100 pt-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-600">Formulir Tamu Publik</a>
                    </nav>
                    <div class="border-t border-slate-100 p-4">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full rounded-xl border border-rose-200 bg-rose-50 px-3 py-2.5 text-sm font-semibold text-rose-700">Keluar</button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Main Content --}}
            <main class="flex-1 p-4 sm:p-6">
                <div class="mx-auto max-w-6xl">
                    <x-flash />
                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>

    {{-- Mobile Bottom Navigation (Quick Field Access) --}}
    <nav class="no-print fixed inset-x-0 bottom-0 z-30 border-t border-slate-200 bg-white/95 backdrop-blur-md lg:hidden">
        <div class="grid grid-cols-4 text-[11px] font-medium">
            @if ($isAdmin)
                <a href="{{ route('admin.beranda') }}" class="flex flex-col items-center justify-center py-2.5 {{ request()->routeIs('admin.beranda') ? 'text-teal-700 font-semibold' : 'text-slate-500' }}">
                    <span>Beranda</span>
                </a>
                <a href="{{ route('admin.laporan') }}" class="flex flex-col items-center justify-center py-2.5 {{ request()->routeIs('admin.laporan*') ? 'text-teal-700 font-semibold' : 'text-slate-500' }}">
                    <span>Laporan</span>
                </a>
                <a href="{{ route('admin.pengguna.index') }}" class="flex flex-col items-center justify-center py-2.5 {{ request()->routeIs('admin.pengguna.*') ? 'text-teal-700 font-semibold' : 'text-slate-500' }}">
                    <span>Pengguna</span>
                </a>
                <a href="{{ route('admin.pos.index') }}" class="flex flex-col items-center justify-center py-2.5 {{ request()->routeIs('admin.pos.*') ? 'text-teal-700 font-semibold' : 'text-slate-500' }}">
                    <span>Pos</span>
                </a>
            @else
                <a href="{{ route('petugas.beranda') }}" class="flex flex-col items-center justify-center py-2.5 {{ request()->routeIs('petugas.beranda') ? 'text-teal-700 font-semibold' : 'text-slate-500' }}">
                    <span>Beranda</span>
                </a>
                <a href="{{ route('petugas.tamu') }}" class="flex flex-col items-center justify-center py-2.5 {{ request()->routeIs('petugas.tamu') ? 'text-teal-700 font-semibold' : 'text-slate-500' }}">
                    <span>Tamu</span>
                </a>
                <a href="{{ route('petugas.pindai') }}" class="flex flex-col items-center justify-center py-2.5 {{ request()->routeIs('petugas.pindai*') ? 'text-teal-700 font-semibold' : 'text-slate-500' }}">
                    <span>Pindai QR</span>
                </a>
                <a href="{{ route('petugas.riwayat') }}" class="flex flex-col items-center justify-center py-2.5 {{ request()->routeIs('petugas.riwayat') ? 'text-teal-700 font-semibold' : 'text-slate-500' }}">
                    <span>Riwayat</span>
                </a>
            @endif
        </div>
    </nav>
</body>
</html>
