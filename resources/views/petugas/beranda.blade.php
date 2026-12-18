<x-layouts.panel title="Beranda Hari Ini">
    {{-- Welcome Banner --}}
    <div class="glass-dark relative mb-5 flex flex-col gap-4 overflow-hidden rounded-3xl p-4 text-white sm:mb-6 sm:flex-row sm:items-center sm:justify-between sm:p-7">
        <div class="absolute -right-16 -top-20 h-56 w-56 rounded-full bg-amber-400/20 blur-3xl"></div>
        <div class="absolute -bottom-20 right-1/3 h-40 w-40 rounded-full bg-red-500/15 blur-3xl"></div>
        <div class="relative min-w-0">
            <div class="flex flex-wrap items-center gap-2 text-[11px] font-semibold uppercase tracking-wider text-amber-300 sm:text-xs">
                <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-300/25 bg-amber-400/10 px-2.5 py-0.5">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                    {{ $user->pos?->nama_pos ?? 'Pos Keamanan' }}
                </span>
                <span class="text-slate-300">{{ now()->translatedFormat('l, d F Y') }}</span>
            </div>
            <h2 class="mt-2 text-lg font-bold text-white sm:text-xl">Selamat bertugas, {{ $user->nama }}</h2>
            <p class="mt-1 max-w-2xl text-xs leading-relaxed text-slate-300 sm:text-sm">
                @if ($user->isPetugasAreaOperasional())
                    Pindai QR Code tamu yang menuju Area Operasional dan verifikasi identitas fisiknya sebelum mengizinkan masuk.
                @else
                    Pantau kedatangan tamu hari ini di Main Gate, bantu cetak kartu QR bila diperlukan, dan catat tamu keluar.
                @endif
            </p>
        </div>

        <div class="relative flex shrink-0 flex-col gap-2 sm:flex-row sm:flex-wrap sm:gap-2.5">
            <a href="{{ route('petugas.pindai') }}"
               class="inline-flex min-h-[46px] w-full items-center justify-center gap-2 rounded-xl bg-amber-400 px-5 py-2.5 text-sm font-bold text-slate-950 shadow-lg shadow-black/25 transition hover:bg-amber-300 active:scale-[.99] sm:w-auto">
                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z" />
                </svg>
                <span>{{ $user->isPetugasAreaOperasional() ? 'Pindai QR (Verifikasi / Keluar)' : 'Pindai QR (Check-out)' }}</span>
            </a>
            <div class="grid gap-2 {{ $user->isPetugasAreaOperasional() ? 'grid-cols-1' : 'grid-cols-2' }} sm:flex">
                @if (! $user->isPetugasAreaOperasional())
                    <a href="{{ route('pendaftaran.create') }}"
                       class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-xl border border-white/15 bg-white/10 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-white/20 sm:text-sm">
                        <span>+ Daftarkan Tamu</span>
                    </a>
                @endif
                <a href="{{ route('petugas.tamu') }}"
                   class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-xl border border-white/15 bg-white/10 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-white/20 sm:text-sm">
                    <span>Daftar Tamu</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Stat Cards (Clickable Quick Filters) --}}
    <div class="mb-5 grid grid-cols-2 gap-2.5 sm:mb-6 sm:grid-cols-3 lg:grid-cols-5 sm:gap-4">
        <a href="{{ route('petugas.tamu') }}" class="group rounded-2xl border border-slate-200 bg-white p-3.5 shadow-2xs transition hover:-translate-y-0.5 hover:border-slate-300 hover:shadow-md sm:p-4">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-medium text-slate-500">Tamu Hari Ini</span>
                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-slate-100 text-slate-600 transition group-hover:bg-slate-200">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Z" /></svg>
                </span>
            </div>
            <div class="mt-2 text-2xl font-bold text-slate-900">{{ $ringkasan['total_hari_ini'] }}</div>
        </a>
        <a href="{{ route('petugas.tamu', ['status' => 'Terdaftar', 'area_tujuan' => 'Area Operasional']) }}" class="group rounded-2xl border border-amber-200 bg-amber-50/60 p-3.5 shadow-2xs transition hover:-translate-y-0.5 hover:border-amber-300 hover:shadow-md sm:p-4">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-medium text-amber-800">Menunggu Verifikasi</span>
                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-amber-100 text-amber-800">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                </span>
            </div>
            <div class="mt-2 text-2xl font-bold text-amber-900">{{ $ringkasan['menunggu_verifikasi'] }}</div>
        </a>
        <a href="{{ route('petugas.tamu', ['status' => 'Disetujui']) }}" class="group rounded-2xl border border-emerald-200 bg-emerald-50/60 p-3.5 shadow-2xs transition hover:-translate-y-0.5 hover:border-emerald-300 hover:shadow-md sm:p-4">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-medium text-emerald-800">Disetujui</span>
                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                </span>
            </div>
            <div class="mt-2 text-2xl font-bold text-emerald-900">{{ $ringkasan['disetujui_hari_ini'] }}</div>
        </a>
        <a href="{{ route('petugas.tamu', ['status' => 'Ditolak']) }}" class="group rounded-2xl border border-rose-200 bg-rose-50/60 p-3.5 shadow-2xs transition hover:-translate-y-0.5 hover:border-rose-300 hover:shadow-md sm:p-4">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-medium text-rose-800">Ditolak</span>
                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-rose-100 text-rose-700">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                </span>
            </div>
            <div class="mt-2 text-2xl font-bold text-rose-900">{{ $ringkasan['ditolak_hari_ini'] }}</div>
        </a>
        <a href="{{ route('petugas.tamu', ['status' => 'Selesai']) }}" class="group col-span-2 rounded-2xl border border-slate-200 bg-white p-3.5 shadow-2xs transition hover:-translate-y-0.5 hover:border-slate-300 hover:shadow-md sm:col-span-1 sm:p-4">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-medium text-slate-500">Selesai (Keluar)</span>
                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-slate-100 text-slate-600">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" /></svg>
                </span>
            </div>
            <div class="mt-2 text-2xl font-bold text-slate-800">{{ $ringkasan['selesai_hari_ini'] }}</div>
        </a>
    </div>

    {{-- Recent Today Guests --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xs">
        <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-4 py-3.5 sm:px-5 sm:py-4">
            <div class="min-w-0">
                <h3 class="text-sm font-bold text-slate-900">Kunjungan Terdaftar Hari Ini</h3>
                <p class="truncate text-xs text-slate-500">Menampilkan maksimal 8 pendaftaran terbaru hari ini.</p>
            </div>
            <a href="{{ route('petugas.tamu') }}" class="shrink-0 text-xs font-semibold text-teal-700 hover:text-teal-800 hover:underline">
                Semua Tamu &rarr;
            </a>
        </div>

        @if ($kunjunganTerbaru->isEmpty())
            <div class="px-6 py-12 text-center">
                <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477" /></svg>
                </div>
                <p class="text-sm font-medium text-slate-700">Belum ada tamu yang terdaftar untuk hari ini.</p>
                <p class="mt-1 text-xs text-slate-400">Data akan muncul otomatis saat tamu mengisi formulir pendaftaran.</p>
                @if (! $user->isPetugasAreaOperasional())
                    <a href="{{ route('pendaftaran.create') }}" class="mt-4 inline-flex items-center rounded-xl bg-red-700 px-4 py-2 text-xs font-semibold text-white transition hover:bg-red-800">
                        + Daftarkan Tamu Sekarang
                    </a>
                @endif
            </div>
        @else
            <div class="divide-y divide-slate-100">
                @foreach ($kunjunganTerbaru as $item)
                    @php
                        $needsAction = $item->memerlukanVerifikasiOperasional() && $item->status === 'Terdaftar' && ! $item->isKedaluwarsa();
                    @endphp
                    <a href="{{ route('petugas.kunjungan.show', $item) }}"
                       class="flex flex-col gap-2.5 px-4 py-3.5 transition hover:bg-slate-50 sm:flex-row sm:items-center sm:justify-between sm:px-5 sm:py-4 {{ $needsAction ? 'border-l-4 border-l-amber-400 bg-amber-50/20' : '' }}">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
                                <span class="break-words text-sm font-semibold text-slate-900">{{ \Illuminate\Support\Str::upper($item->tamu->nama) }}</span>
                                <x-area-badge :area="$item->area_tujuan" />
                                <x-status-badge :status="$item->status" :kedaluwarsa="$item->isKedaluwarsa()" />
                            </div>
                            <div class="mt-1 flex flex-wrap items-center gap-x-2.5 gap-y-1 text-xs text-slate-500">
                                <span class="break-words">{{ \Illuminate\Support\Str::upper($item->tamu->instansi) }}</span>
                                <span class="text-slate-300">&bull;</span>
                                <span class="break-words">Tujuan: {{ \Illuminate\Support\Str::upper($item->pihak_dituju) }}</span>
                                <span class="text-slate-300">&bull;</span>
                                <span class="font-mono text-slate-600">{{ \Illuminate\Support\Str::upper($item->kode_qr) }}</span>
                            </div>
                        </div>
                        <div class="flex items-center justify-between gap-3 border-t border-slate-100 pt-2 text-xs text-slate-500 sm:border-0 sm:pt-0 sm:justify-end">
                            <span>{{ $item->waktu_dibuat?->format('H:i') }} WIB</span>
                            <span class="font-semibold text-teal-700">Detail &rarr;</span>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</x-layouts.panel>
