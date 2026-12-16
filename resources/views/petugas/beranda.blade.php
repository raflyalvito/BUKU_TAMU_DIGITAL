<x-layouts.panel title="Beranda Hari Ini">
    {{-- Welcome Banner --}}
    <div class="mb-6 flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs sm:flex-row sm:items-center sm:justify-between sm:p-6">
        <div>
            <div class="text-xs font-semibold uppercase tracking-wider text-teal-700">
                {{ $user->pos?->nama_pos ?? 'Pos Keamanan' }} · {{ now()->translatedFormat('l, d F Y') }}
            </div>
            <h2 class="mt-1 text-xl font-bold text-slate-900">Selamat bertugas, {{ $user->nama }}</h2>
            <p class="mt-1 text-sm text-slate-600">
                @if ($user->isPetugasAreaOperasional())
                    Pindai QR Code tamu yang menuju Area Operasional dan verifikasi identitas fisiknya sebelum mengizinkan masuk.
                @else
                    Pantau kedatangan tamu hari ini di Main Gate, bantu cetak kartu QR bila diperlukan, dan catat tamu keluar.
                @endif
            </p>
        </div>

        <div class="flex shrink-0 flex-wrap gap-2.5">
            <a href="{{ route('petugas.pindai') }}"
               class="inline-flex min-h-[44px] items-center gap-2 rounded-xl bg-teal-700 px-5 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-teal-800">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5Z" /></svg>
                <span>{{ $user->isPetugasAreaOperasional() ? 'Pindai QR (Verifikasi / Keluar)' : 'Pindai QR (Check-out)' }}</span>
            </a>
            @if (! $user->isPetugasAreaOperasional())
                <a href="{{ route('pendaftaran.create') }}"
                   class="inline-flex min-h-[44px] items-center gap-2 rounded-xl border border-teal-200 bg-teal-50 px-4 py-2.5 text-sm font-semibold text-teal-800 transition hover:bg-teal-100">
                    <span>+ Daftarkan Tamu</span>
                </a>
            @endif
            <a href="{{ route('petugas.tamu') }}"
               class="inline-flex min-h-[44px] items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                <span>Lihat Daftar Tamu</span>
            </a>
        </div>
    </div>

    {{-- Stat Cards --}}
    <div class="mb-6 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5 sm:gap-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-2xs">
            <div class="text-xs font-medium text-slate-500">Tamu Hari Ini</div>
            <div class="mt-2 text-2xl font-bold text-slate-900">{{ $ringkasan['total_hari_ini'] }}</div>
        </div>
        <div class="rounded-2xl border border-amber-200 bg-amber-50/50 p-4 shadow-2xs">
            <div class="text-xs font-medium text-amber-800">Menunggu Verifikasi</div>
            <div class="mt-2 text-2xl font-bold text-amber-900">{{ $ringkasan['menunggu_verifikasi'] }}</div>
        </div>
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50/50 p-4 shadow-2xs">
            <div class="text-xs font-medium text-emerald-800">Disetujui</div>
            <div class="mt-2 text-2xl font-bold text-emerald-900">{{ $ringkasan['disetujui_hari_ini'] }}</div>
        </div>
        <div class="rounded-2xl border border-rose-200 bg-rose-50/50 p-4 shadow-2xs">
            <div class="text-xs font-medium text-rose-800">Ditolak</div>
            <div class="mt-2 text-2xl font-bold text-rose-900">{{ $ringkasan['ditolak_hari_ini'] }}</div>
        </div>
        <div class="col-span-2 sm:col-span-1 rounded-2xl border border-slate-200 bg-white p-4 shadow-2xs">
            <div class="text-xs font-medium text-slate-500">Selesai (Keluar)</div>
            <div class="mt-2 text-2xl font-bold text-slate-800">{{ $ringkasan['selesai_hari_ini'] }}</div>
        </div>
    </div>

    {{-- Recent Today Guests --}}
    <div class="rounded-2xl border border-slate-200 bg-white shadow-2xs overflow-hidden">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Kunjungan Terdaftar Hari Ini</h3>
                <p class="text-xs text-slate-500">Menampilkan maksimal 8 pendaftaran terbaru hari ini.</p>
            </div>
            <a href="{{ route('petugas.tamu') }}" class="text-xs font-semibold text-teal-700 hover:text-teal-800 hover:underline">
                Semua Tamu &rarr;
            </a>
        </div>

        @if ($kunjunganTerbaru->isEmpty())
            <div class="px-6 py-12 text-center">
                <p class="text-sm font-medium text-slate-600">Belum ada tamu yang terdaftar untuk hari ini.</p>
                <p class="mt-1 text-xs text-slate-400">Data akan muncul otomatis saat tamu mengisi formulir pendaftaran.</p>
            </div>
        @else
            <div class="divide-y divide-slate-100">
                @foreach ($kunjunganTerbaru as $item)
                    <a href="{{ route('petugas.kunjungan.show', $item) }}"
                       class="flex flex-col gap-3 px-5 py-4 transition hover:bg-slate-50 sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-semibold text-slate-900">{{ $item->tamu->nama }}</span>
                                <x-area-badge :area="$item->area_tujuan" />
                                <x-status-badge :status="$item->status" :kedaluwarsa="$item->isKedaluwarsa()" />
                            </div>
                            <div class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-500">
                                <span>{{ $item->tamu->instansi }}</span>
                                <span>&bull;</span>
                                <span>Tujuan: {{ $item->pihak_dituju }}</span>
                                <span>&bull;</span>
                                <span class="font-mono text-slate-600">{{ $item->kode_qr }}</span>
                            </div>
                        </div>
                        <div class="flex items-center justify-between gap-3 text-xs text-slate-500 sm:justify-end">
                            <span>{{ $item->waktu_dibuat?->format('H:i') }} WIB</span>
                            <span class="font-semibold text-teal-700">Detail &rarr;</span>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</x-layouts.panel>
