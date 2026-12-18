<x-layouts.panel title="Beranda Rekap Admin">
    <section class="glass-dark relative mb-5 overflow-hidden rounded-3xl p-4 text-white sm:mb-6 sm:px-7 sm:py-6">
        <div class="absolute -right-10 -top-12 h-40 w-40 rounded-full bg-amber-400/20 blur-3xl"></div>
        <div class="relative flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div class="min-w-0">
                <p class="text-[11px] font-bold uppercase tracking-[.16em] text-amber-300 sm:text-xs">Pusat kendali</p>
                <h2 class="mt-1 text-lg font-bold tracking-tight sm:text-xl">Ringkasan aktivitas kunjungan</h2>
                <p class="mt-1 text-xs leading-relaxed text-slate-300 sm:text-sm">Pantau kunjungan, status verifikasi, petugas, dan pos aktif dari satu tempat.</p>
            </div>
            <div class="flex flex-col gap-2 sm:flex-row sm:shrink-0">
                <a href="{{ route('admin.laporan') }}" class="inline-flex min-h-[44px] w-full items-center justify-center rounded-xl bg-amber-400 px-4 py-2 text-xs font-bold text-slate-950 shadow-sm transition hover:bg-amber-300 sm:w-auto">Buka laporan lengkap &rarr;</a>
                <div class="grid grid-cols-2 gap-2 sm:flex">
                    <a href="{{ route('admin.pengguna.index') }}" class="inline-flex min-h-[40px] items-center justify-center rounded-xl border border-white/15 bg-white/10 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-white/20">Pengguna</a>
                    <a href="{{ route('admin.pos.index') }}" class="inline-flex min-h-[40px] items-center justify-center rounded-xl border border-white/15 bg-white/10 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-white/20">Pos</a>
                </div>
            </div>
        </div>
    </section>

    {{-- Top Metrics --}}
    <div class="mb-5 grid grid-cols-2 gap-2.5 sm:mb-6 sm:grid-cols-4 sm:gap-4">
        <div class="rounded-2xl border border-slate-800 bg-slate-950 p-3.5 text-white shadow-lg shadow-slate-950/15 sm:p-5">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-medium text-slate-300">Hari Ini</span>
                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-white/10 text-amber-300">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
                </span>
            </div>
            <div class="mt-2 text-2xl font-bold text-white">{{ $statistik['kunjungan_hari_ini'] }}</div>
            <div class="mt-1 text-[11px] text-amber-300 sm:text-xs">{{ $statistik['menunggu_hari_ini'] }} menunggu verifikasi</div>
        </div>
        <div class="rounded-2xl border border-orange-200 bg-gradient-to-br from-orange-50 to-amber-50/70 p-3.5 shadow-2xs sm:p-5">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-medium text-slate-600">Bulan Ini</span>
                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-orange-100 text-orange-800">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" /></svg>
                </span>
            </div>
            <div class="mt-2 text-2xl font-bold text-slate-900">{{ $statistik['kunjungan_bulan_ini'] }}</div>
            <div class="mt-1 text-[11px] text-slate-500 sm:text-xs">{{ now()->translatedFormat('F Y') }}</div>
        </div>
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50/40 p-3.5 shadow-2xs sm:p-5">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-medium text-emerald-800">Verifikasi (Bln)</span>
                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                </span>
            </div>
            <div class="mt-2 flex flex-wrap items-baseline gap-1.5 sm:gap-2">
                <span class="text-2xl font-bold text-emerald-900">{{ $statistik['disetujui_bulan_ini'] }}</span>
                <span class="text-xs font-semibold text-rose-700 sm:text-sm">/ {{ $statistik['ditolak_bulan_ini'] }} ditolak</span>
            </div>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-3.5 shadow-2xs sm:p-5">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-medium text-slate-500">Petugas &amp; Pos</span>
                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-600">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" /></svg>
                </span>
            </div>
            <div class="mt-2 text-2xl font-bold text-slate-900">{{ $statistik['petugas_aktif'] }} <span class="text-xs font-normal text-slate-500 sm:text-sm">petugas</span></div>
            <div class="mt-1 text-[11px] text-slate-500 sm:text-xs">{{ $statistik['pos_aktif'] }} pos aktif</div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-5 lg:grid-cols-3 lg:gap-6">
        {{-- Distribusi Area --}}
        <div class="h-fit rounded-2xl border border-slate-200 bg-white p-4 shadow-2xs sm:p-5">
            <h3 class="text-sm font-bold text-slate-900">Distribusi Area (Bulan Ini)</h3>
            <p class="mt-0.5 text-xs text-slate-500">Perbandingan tujuan kunjungan bulan berjalan.</p>
            @php
                $totalArea = max(1, array_sum($perArea));
                $areas = [
                    'Area Operasional' => 'bg-amber-500',
                    'Office' => 'bg-orange-500',
                    'Camp' => 'bg-violet-500',
                ];
            @endphp
            <div class="mt-4 space-y-4 sm:mt-5">
                @foreach ($areas as $namaArea => $barColor)
                    @php
                        $jumlah = $perArea[$namaArea] ?? 0;
                        $persen = array_sum($perArea) > 0 ? round(($jumlah / $totalArea) * 100) : 0;
                    @endphp
                    <div>
                        <div class="flex items-center justify-between text-xs font-medium text-slate-700">
                            <span>{{ $namaArea }}</span>
                            <span class="font-bold text-slate-900">{{ $jumlah }} <span class="font-normal text-slate-400">({{ $persen }}%)</span></span>
                        </div>
                        <div class="mt-1.5 h-2.5 w-full overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full rounded-full {{ $barColor }}" style="width: {{ $jumlah > 0 ? max(6, $persen) : 0 }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Kunjungan Terbaru --}}
        <div class="lg:col-span-2 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xs">
            <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-4 py-3.5 sm:px-5 sm:py-4">
                <div class="min-w-0">
                    <h3 class="text-sm font-bold text-slate-900">Kunjungan Terbaru</h3>
                    <p class="truncate text-xs text-slate-500">Pemantauan kedatangan dan status verifikasi terkini.</p>
                </div>
                <a href="{{ route('admin.laporan') }}" class="shrink-0 text-xs font-semibold text-teal-700 hover:underline">
                    Buka Laporan &rarr;
                </a>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse ($kunjunganTerbaru as $item)
                    <a href="{{ route('admin.kunjungan.show', $item) }}" class="flex flex-col gap-2 px-4 py-3.5 transition hover:bg-slate-50 sm:flex-row sm:items-center sm:justify-between sm:px-5">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
                                <span class="break-words text-sm font-semibold text-slate-900">{{ \Illuminate\Support\Str::upper($item->tamu->nama) }}</span>
                                <x-area-badge :area="$item->area_tujuan" />
                            </div>
                            <div class="mt-0.5 break-words text-xs text-slate-500">
                                {{ \Illuminate\Support\Str::upper($item->tamu->instansi) }} · {{ $item->tanggal_kunjungan->format('d/m/Y') }}
                            </div>
                        </div>
                        <div class="flex items-center justify-between gap-3 border-t border-slate-100 pt-2 sm:border-0 sm:pt-0 sm:justify-end">
                            <x-status-badge :status="$item->status" :kedaluwarsa="$item->isKedaluwarsa()" />
                            <span class="text-xs font-semibold text-teal-700">Detail &rarr;</span>
                        </div>
                    </a>
                @empty
                    <div class="px-6 py-12 text-center text-sm text-slate-500">Belum ada data kunjungan.</div>
                @endforelse
            </div>
        </div>
    </div>
</x-layouts.panel>
