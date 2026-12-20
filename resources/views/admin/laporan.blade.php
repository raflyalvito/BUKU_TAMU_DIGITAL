<x-layouts.panel title="Laporan & Rekap Kunjungan">
    {{-- Print Letterhead --}}
    <div class="hidden print:flex items-center gap-4 border-b-2 border-slate-900 pb-4 mb-5">
        <x-brand-logo size="lg" :badge="false" />
        <div class="min-w-0 flex-1">
            <div class="text-xs font-bold uppercase tracking-wider text-red-700">PetroChina International Jabung Ltd · Site BGP</div>
            <h2 class="text-lg font-bold text-slate-900">Laporan &amp; Rekap Kunjungan Tamu</h2>
            <p class="text-xs text-slate-600">
                Periode: {{ \Illuminate\Support\Carbon::parse($filters['tanggal_dari'])->format('d/m/Y') }} s/d {{ \Illuminate\Support\Carbon::parse($filters['tanggal_sampai'])->format('d/m/Y') }}
                @if ($filters['status']) · Status: {{ $filters['status'] }} @endif
                @if ($filters['area_tujuan']) · Area: {{ $filters['area_tujuan'] }} @endif
            </p>
        </div>
    </div>

    <div class="no-print mb-4 flex flex-col justify-between gap-2 sm:mb-5 sm:flex-row sm:items-end">
        <div>
            <p class="text-xs font-bold uppercase tracking-[.14em] text-red-700">Pelaporan terpusat</p>
            <p class="mt-1 text-xs text-slate-600 sm:text-sm">Gunakan filter untuk menyusun rekap dan mengunduh data kunjungan.</p>
        </div>
        <span class="text-xs font-medium text-slate-500">Periode bawaan: bulan berjalan</span>
    </div>

    {{-- Quick Date Presets --}}
    @php
        $todayStr = today()->toDateString();
        $weekStartStr = today()->subDays(6)->toDateString();
        $monthStartStr = today()->startOfMonth()->toDateString();
        $lastMonthStart = today()->subMonthNoOverflow()->startOfMonth()->toDateString();
        $lastMonthEnd = today()->subMonthNoOverflow()->endOfMonth()->toDateString();
    @endphp
    <div class="no-print -mx-1 mb-4 flex items-center gap-2 overflow-x-auto px-1 pb-1">
        <a href="{{ route('admin.laporan', ['tanggal_dari' => $todayStr, 'tanggal_sampai' => $todayStr]) }}"
           class="shrink-0 rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ $filters['tanggal_dari'] === $todayStr && $filters['tanggal_sampai'] === $todayStr ? 'bg-slate-900 text-white shadow-xs' : 'border border-slate-200 bg-white text-slate-600 hover:bg-slate-50' }}">
            Hari Ini
        </a>
        <a href="{{ route('admin.laporan', ['tanggal_dari' => $weekStartStr, 'tanggal_sampai' => $todayStr]) }}"
           class="shrink-0 rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ $filters['tanggal_dari'] === $weekStartStr && $filters['tanggal_sampai'] === $todayStr ? 'bg-slate-900 text-white shadow-xs' : 'border border-slate-200 bg-white text-slate-600 hover:bg-slate-50' }}">
            7 Hari Terakhir
        </a>
        <a href="{{ route('admin.laporan', ['tanggal_dari' => $monthStartStr, 'tanggal_sampai' => $todayStr]) }}"
           class="shrink-0 rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ $filters['tanggal_dari'] === $monthStartStr && $filters['tanggal_sampai'] === $todayStr ? 'bg-slate-900 text-white shadow-xs' : 'border border-slate-200 bg-white text-slate-600 hover:bg-slate-50' }}">
            Bulan Ini
        </a>
        <a href="{{ route('admin.laporan', ['tanggal_dari' => $lastMonthStart, 'tanggal_sampai' => $lastMonthEnd]) }}"
           class="shrink-0 rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ $filters['tanggal_dari'] === $lastMonthStart && $filters['tanggal_sampai'] === $lastMonthEnd ? 'bg-slate-900 text-white shadow-xs' : 'border border-slate-200 bg-white text-slate-600 hover:bg-slate-50' }}">
            Bulan Lalu
        </a>
    </div>

    {{-- Filter & Export --}}
    <form method="GET" action="{{ route('admin.laporan') }}"
          class="no-print mb-5 rounded-3xl border border-slate-200 bg-white p-4 shadow-xl shadow-slate-950/[.05] sm:p-5">
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-5">
            <div>
                <label for="tanggal_dari" class="block text-xs font-semibold text-slate-600">Dari Tanggal</label>
                <input type="date" id="tanggal_dari" name="tanggal_dari" value="{{ $filters['tanggal_dari'] }}"
                       class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2.5 text-base text-slate-900 sm:py-2 sm:text-sm">
            </div>
            <div>
                <label for="tanggal_sampai" class="block text-xs font-semibold text-slate-600">Sampai Tanggal</label>
                <input type="date" id="tanggal_sampai" name="tanggal_sampai" value="{{ $filters['tanggal_sampai'] }}"
                       class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2.5 text-base text-slate-900 sm:py-2 sm:text-sm">
            </div>
            <div>
                <label for="status" class="block text-xs font-semibold text-slate-600">Status</label>
                <select id="status" name="status" class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2.5 text-base text-slate-900 sm:py-2 sm:text-sm">
                    <option value="">Semua Status</option>
                    @foreach (['Terdaftar', 'Disetujui', 'Ditolak', 'Selesai'] as $st)
                        <option value="{{ $st }}" @selected($filters['status'] === $st)>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="area_tujuan" class="block text-xs font-semibold text-slate-600">Area Tujuan</label>
                <select id="area_tujuan" name="area_tujuan" class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2.5 text-base text-slate-900 sm:py-2 sm:text-sm">
                    <option value="">Semua Area</option>
                    @foreach (['Office', 'Camp', 'Area Operasional'] as $area)
                        <option value="{{ $area }}" @selected($filters['area_tujuan'] === $area)>{{ $area }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="q" class="block text-xs font-semibold text-slate-600">Kata Kunci</label>
                <input type="text" id="q" name="q" value="{{ $filters['q'] }}" placeholder="Nama / Instansi / QR"
                       class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2.5 text-base text-slate-900 sm:py-2 sm:text-sm">
            </div>
        </div>

        <div class="mt-4 flex flex-col gap-2.5 sm:flex-row sm:items-center sm:justify-between">
            <div class="grid grid-cols-2 gap-2 sm:flex sm:items-center">
                <a href="{{ route('admin.laporan.ekspor', request()->query()) }}"
                   class="inline-flex min-h-[42px] items-center justify-center gap-2 rounded-xl border border-emerald-300 bg-emerald-50 px-4 py-2 text-xs font-semibold text-emerald-800 transition hover:bg-emerald-100">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
                    <span>Unduh Excel</span>
                </a>
                <button type="button" onclick="window.print()"
                        class="inline-flex min-h-[42px] items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659" /></svg>
                    <span>Cetak</span>
                </button>
            </div>

            <div class="grid grid-cols-2 gap-2 sm:flex sm:items-center">
                <a href="{{ route('admin.laporan') }}" class="inline-flex min-h-[42px] items-center justify-center rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">Reset</a>
                <button type="submit" class="inline-flex min-h-[42px] items-center justify-center rounded-xl bg-teal-700 px-4 py-2 text-xs font-semibold text-white hover:bg-teal-800">Tampilkan Rekap</button>
            </div>
        </div>
    </form>

    {{-- Period Summary --}}
    <div class="mb-5 grid grid-cols-2 gap-2.5 sm:grid-cols-5 sm:gap-3">
        <div class="rounded-xl border border-slate-200 bg-white p-3.5">
            <div class="text-xs text-slate-500">Total Kunjungan</div>
            <div class="mt-1 text-xl font-bold text-slate-900">{{ $rekap['total'] }}</div>
        </div>
        <div class="rounded-xl border border-sky-200 bg-sky-50/50 p-3.5">
            <div class="text-xs text-sky-800">Terdaftar</div>
            <div class="mt-1 text-xl font-bold text-sky-900">{{ $rekap['terdaftar'] }}</div>
        </div>
        <div class="rounded-xl border border-emerald-200 bg-emerald-50/50 p-3.5">
            <div class="text-xs text-emerald-800">Disetujui</div>
            <div class="mt-1 text-xl font-bold text-emerald-900">{{ $rekap['disetujui'] }}</div>
        </div>
        <div class="rounded-xl border border-rose-200 bg-rose-50/50 p-3.5">
            <div class="text-xs text-rose-800">Ditolak</div>
            <div class="mt-1 text-xl font-bold text-rose-900">{{ $rekap['ditolak'] }}</div>
        </div>
        <div class="col-span-2 rounded-xl border border-slate-200 bg-slate-50 p-3.5 sm:col-span-1">
            <div class="text-xs text-slate-600">Selesai</div>
            <div class="mt-1 text-xl font-bold text-slate-800">{{ $rekap['selesai'] }}</div>
        </div>
    </div>

    {{-- Table & Mobile Cards --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xs">
        <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3.5 sm:px-5">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Data Kunjungan</h2>
                <p class="mt-0.5 text-xs text-slate-500">{{ $kunjunganList->total() }} data ditemukan</p>
            </div>
        </div>

        @if ($kunjunganList->isEmpty())
            <div class="px-6 py-14 text-center text-sm text-slate-500">
                Tidak ada data kunjungan pada periode dan filter yang dipilih.
            </div>
        @else
            {{-- Desktop Table --}}
            <div class="hidden md:block overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-3.5">Tanggal</th>
                            <th class="px-5 py-3.5">Tamu &amp; Instansi</th>
                            <th class="px-5 py-3.5">Area &amp; Pihak Dituju</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5">Verifikasi</th>
                            <th class="px-5 py-3.5 text-right no-print">Detail</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($kunjunganList as $item)
                            @php $verif = $item->verifikasiTerakhir; @endphp
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3.5 whitespace-nowrap text-xs text-slate-600">
                                    <div class="font-semibold text-slate-900">{{ $item->tanggal_kunjungan->format('d/m/Y') }}</div>
                                    <div class="font-mono text-[11px] text-slate-400">{{ $item->kode_qr }}</div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="font-semibold text-slate-900">{{ \Illuminate\Support\Str::upper($item->tamu->nama) }}</div>
                                    <div class="text-xs text-slate-500">{{ \Illuminate\Support\Str::upper($item->tamu->instansi) }}</div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <x-area-badge :area="$item->area_tujuan" />
                                    <div class="mt-1 text-xs text-slate-600">{{ \Illuminate\Support\Str::upper($item->pihak_dituju) }}</div>
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <x-status-badge :status="$item->status" :kedaluwarsa="$item->isKedaluwarsa()" />
                                </td>
                                <td class="px-5 py-3.5 text-xs text-slate-600">
                                    @if ($verif)
                                        <div class="font-medium text-slate-800">{{ $verif->user?->nama ?? '-' }}</div>
                                        <div>{{ $verif->pos?->nama_pos ?? '-' }} · {{ $verif->waktu?->format('H:i') }}</div>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="no-print px-5 py-3.5 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.kunjungan.show', $item) }}" class="text-xs font-semibold text-teal-700 hover:underline">Lihat &rarr;</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile Card List --}}
            <div class="divide-y divide-slate-100 md:hidden">
                @foreach ($kunjunganList as $item)
                    @php $verif = $item->verifikasiTerakhir; @endphp
                    <a href="{{ route('admin.kunjungan.show', $item) }}" class="block p-4 transition active:bg-slate-50">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <div class="break-words text-sm font-bold text-slate-900">{{ \Illuminate\Support\Str::upper($item->tamu->nama) }}</div>
                                <div class="mt-0.5 break-words text-xs text-slate-500">{{ \Illuminate\Support\Str::upper($item->tamu->instansi) }}</div>
                            </div>
                            <x-status-badge :status="$item->status" :kedaluwarsa="$item->isKedaluwarsa()" class="shrink-0" />
                        </div>

                        <div class="mt-2.5 flex flex-wrap items-center gap-2 text-xs text-slate-600">
                            <x-area-badge :area="$item->area_tujuan" />
                            <span class="text-slate-300">&bull;</span>
                            <span class="break-words font-medium text-slate-700">{{ \Illuminate\Support\Str::upper($item->pihak_dituju) }}</span>
                        </div>

                        @if ($verif)
                            <div class="mt-2.5 rounded-xl bg-slate-50 px-3 py-2 text-[11px] text-slate-600">
                                <span class="font-semibold text-slate-800">{{ $verif->user?->nama ?? '-' }}</span>
                                <span>· {{ $verif->pos?->nama_pos ?? '-' }} ({{ $verif->waktu?->format('H:i') }})</span>
                            </div>
                        @endif

                        <div class="mt-2.5 flex items-center justify-between border-t border-slate-100 pt-2 text-[11px] text-slate-500">
                            <span class="font-mono font-semibold text-slate-600">{{ $item->kode_qr }}</span>
                            <span>{{ $item->tanggal_kunjungan->format('d/m/Y') }} · Lihat &rarr;</span>
                        </div>
                    </a>
                @endforeach
            </div>

            @if ($kunjunganList->hasPages())
                <div class="no-print border-t border-slate-100 px-4 py-3.5 sm:px-5">
                    {{ $kunjunganList->links() }}
                </div>
            @endif
        @endif
    </div>
</x-layouts.panel>
