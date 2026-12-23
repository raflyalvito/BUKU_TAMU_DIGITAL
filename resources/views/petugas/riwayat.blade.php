<x-layouts.panel title="Riwayat Kunjungan">
    <div class="mb-4 sm:mb-5">
        <p class="text-xs font-bold uppercase tracking-[.14em] text-red-700">Arsip operasional</p>
        <p class="mt-1 text-xs text-slate-600 sm:text-sm">Telusuri rekam jejak kunjungan serta hasil verifikasi berdasarkan rentang waktu, status, atau area tujuan.</p>
    </div>

    {{-- Quick Date Presets --}}
    @php
        $todayStr = today()->toDateString();
        $weekStartStr = today()->subDays(6)->toDateString();
        $monthStartStr = today()->startOfMonth()->toDateString();
    @endphp
    <div class="-mx-1 mb-4 flex items-center gap-2 overflow-x-auto px-1 pb-1">
        <a href="{{ route('petugas.riwayat', ['tanggal_dari' => $todayStr, 'tanggal_sampai' => $todayStr]) }}"
           class="shrink-0 rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ $filters['tanggal_dari'] === $todayStr && $filters['tanggal_sampai'] === $todayStr ? 'bg-slate-900 text-white shadow-xs' : 'border border-slate-200 bg-white text-slate-600 hover:bg-slate-50' }}">
            Hari Ini
        </a>
        <a href="{{ route('petugas.riwayat', ['tanggal_dari' => $weekStartStr, 'tanggal_sampai' => $todayStr]) }}"
           class="shrink-0 rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ $filters['tanggal_dari'] === $weekStartStr && $filters['tanggal_sampai'] === $todayStr ? 'bg-slate-900 text-white shadow-xs' : 'border border-slate-200 bg-white text-slate-600 hover:bg-slate-50' }}">
            7 Hari Terakhir
        </a>
        <a href="{{ route('petugas.riwayat', ['tanggal_dari' => $monthStartStr, 'tanggal_sampai' => $todayStr]) }}"
           class="shrink-0 rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ $filters['tanggal_dari'] === $monthStartStr && $filters['tanggal_sampai'] === $todayStr ? 'bg-slate-900 text-white shadow-xs' : 'border border-slate-200 bg-white text-slate-600 hover:bg-slate-50' }}">
            Bulan Ini
        </a>
        <a href="{{ route('petugas.riwayat') }}"
           class="shrink-0 rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ !$filters['tanggal_dari'] && !$filters['tanggal_sampai'] && !$filters['status'] && !$filters['area_tujuan'] && !$filters['q'] ? 'bg-slate-900 text-white shadow-xs' : 'border border-slate-200 bg-white text-slate-600 hover:bg-slate-50' }}">
            Semua Waktu
        </a>
    </div>

    {{-- Filter --}}
    <form method="GET" action="{{ route('petugas.riwayat') }}"
          class="mb-5 rounded-3xl border border-slate-200 bg-white p-4 shadow-xl shadow-slate-950/[.05] sm:p-5">
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-5">
            <div class="sm:col-span-2 lg:col-span-1">
                <label for="q" class="block text-xs font-semibold text-slate-600">Cari Tamu / QR</label>
                <input type="text" id="q" name="q" value="{{ $filters['q'] }}"
                       placeholder="Nama, instansi, QR..."
                       class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2.5 text-base text-slate-900 focus:border-teal-600 focus:outline-none sm:py-2 sm:text-sm">
            </div>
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
        </div>
        <div class="mt-3 flex justify-end gap-2">
            <a href="{{ route('petugas.riwayat') }}" class="inline-flex min-h-[40px] items-center rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">Reset</a>
            <button type="submit" class="inline-flex min-h-[40px] items-center rounded-xl bg-teal-700 px-4 py-2 text-xs font-semibold text-white hover:bg-teal-800">Tampilkan</button>
        </div>
    </form>

    {{-- Table & Mobile Cards --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xs">
        <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3.5 sm:px-5">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Arsip Kunjungan</h2>
                <p class="mt-0.5 text-xs text-slate-500">{{ $riwayatList->total() }} data ditemukan</p>
            </div>
        </div>

        @if ($riwayatList->isEmpty())
            <div class="px-6 py-14 text-center text-sm text-slate-500">
                Belum ada riwayat kunjungan yang sesuai filter.
            </div>
        @else
            {{-- Desktop Table --}}
            <div class="hidden md:block overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-3.5">Tanggal</th>
                            <th class="px-5 py-3.5">Tamu &amp; Instansi</th>
                            <th class="px-5 py-3.5">Area</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5">Hasil Verifikasi</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($riwayatList as $item)
                            @php $verif = $item->verifikasi->first(); @endphp
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3.5 whitespace-nowrap text-xs text-slate-600">
                                    <div class="font-semibold text-slate-900">{{ $item->tanggal_kunjungan->format('d/m/Y') }}</div>
                                    <div>{{ $item->waktu_dibuat?->format('H:i') }} WIB</div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="font-semibold text-slate-900">{{ \Illuminate\Support\Str::upper($item->tamu?->nama ?? 'DATA TAMU TIDAK TERSEDIA') }}</div>
                                    <div class="text-xs text-slate-500">{{ \Illuminate\Support\Str::upper($item->tamu?->instansi ?? '-') }}</div>
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <x-area-badge :area="$item->area_tujuan" />
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <x-status-badge :status="$item->status" :kedaluwarsa="$item->isKedaluwarsa()" />
                                </td>
                                <td class="px-5 py-3.5 text-xs text-slate-600">
                                    @if ($verif)
                                        <div class="font-medium text-slate-800">{{ $verif->user?->nama ?? '-' }} · {{ $verif->pos?->nama_pos ?? '-' }}</div>
                                        <div class="text-slate-500">{{ $verif->waktu?->format('d/m/Y H:i') }}</div>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    <a href="{{ route('petugas.kunjungan.show', $item) }}" class="text-xs font-semibold text-teal-700 hover:underline">
                                        Detail &rarr;
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile Card List --}}
            <div class="divide-y divide-slate-100 md:hidden">
                @foreach ($riwayatList as $item)
                    @php $verif = $item->verifikasi->first(); @endphp
                    <a href="{{ route('petugas.kunjungan.show', $item) }}" class="block p-4 transition active:bg-slate-50">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <div class="break-words text-sm font-bold text-slate-900">{{ \Illuminate\Support\Str::upper($item->tamu?->nama ?? 'DATA TAMU TIDAK TERSEDIA') }}</div>
                                <div class="mt-0.5 break-words text-xs text-slate-500">{{ \Illuminate\Support\Str::upper($item->tamu?->instansi ?? '-') }}</div>
                            </div>
                            <x-status-badge :status="$item->status" :kedaluwarsa="$item->isKedaluwarsa()" class="shrink-0" />
                        </div>

                        <div class="mt-2.5 flex flex-wrap items-center gap-2 text-xs text-slate-600">
                            <x-area-badge :area="$item->area_tujuan" />
                            <span class="text-slate-300">&bull;</span>
                            <span class="font-medium text-slate-700">{{ $item->tanggal_kunjungan->format('d/m/Y') }}</span>
                            <span class="text-slate-400">{{ $item->waktu_dibuat?->format('H:i') }} WIB</span>
                        </div>

                        @if ($verif)
                            <div class="mt-2.5 rounded-xl bg-slate-50 px-3 py-2 text-[11px] text-slate-600">
                                <span class="font-semibold text-slate-800">{{ $verif->user?->nama ?? '-' }}</span>
                                <span>· {{ $verif->pos?->nama_pos ?? '-' }}</span>
                                <span class="block text-slate-400">{{ $verif->waktu?->format('d/m/Y H:i') }} WIB</span>
                            </div>
                        @endif

                        <div class="mt-2.5 flex items-center justify-between border-t border-slate-100 pt-2 text-[11px] text-slate-500">
                            <span class="font-mono font-semibold text-slate-600">{{ \Illuminate\Support\Str::upper($item->kode_qr) }}</span>
                            <span class="font-semibold text-teal-700">Detail &rarr;</span>
                        </div>
                    </a>
                @endforeach
            </div>

            @if ($riwayatList->hasPages())
                <div class="border-t border-slate-100 px-4 py-3.5 sm:px-5">
                    {{ $riwayatList->links() }}
                </div>
            @endif
        @endif
    </div>
</x-layouts.panel>
