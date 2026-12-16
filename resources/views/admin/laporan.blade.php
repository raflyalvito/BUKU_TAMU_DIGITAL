<x-layouts.panel title="Laporan & Rekap Kunjungan">
    {{-- Filter & Export --}}
    <form method="GET" action="{{ route('admin.laporan') }}"
          class="mb-5 rounded-2xl border border-slate-200 bg-white p-4 shadow-2xs sm:p-5">
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-5">
            <div>
                <label for="tanggal_dari" class="block text-xs font-semibold text-slate-600">Dari Tanggal</label>
                <input type="date" id="tanggal_dari" name="tanggal_dari" value="{{ $filters['tanggal_dari'] }}"
                       class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-900">
            </div>
            <div>
                <label for="tanggal_sampai" class="block text-xs font-semibold text-slate-600">Sampai Tanggal</label>
                <input type="date" id="tanggal_sampai" name="tanggal_sampai" value="{{ $filters['tanggal_sampai'] }}"
                       class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-900">
            </div>
            <div>
                <label for="status" class="block text-xs font-semibold text-slate-600">Status</label>
                <select id="status" name="status" class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-900">
                    <option value="">Semua Status</option>
                    @foreach (['Terdaftar', 'Disetujui', 'Ditolak', 'Selesai'] as $st)
                        <option value="{{ $st }}" @selected($filters['status'] === $st)>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="area_tujuan" class="block text-xs font-semibold text-slate-600">Area Tujuan</label>
                <select id="area_tujuan" name="area_tujuan" class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-900">
                    <option value="">Semua Area</option>
                    @foreach (['Office', 'Camp', 'Area Operasional'] as $area)
                        <option value="{{ $area }}" @selected($filters['area_tujuan'] === $area)>{{ $area }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="q" class="block text-xs font-semibold text-slate-600">Kata Kunci</label>
                <input type="text" id="q" name="q" value="{{ $filters['q'] }}" placeholder="Nama / Instansi / QR"
                       class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-900">
            </div>
        </div>

        <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('admin.laporan.ekspor', request()->query()) }}"
               class="inline-flex items-center gap-2 rounded-xl border border-emerald-300 bg-emerald-50 px-4 py-2 text-xs font-semibold text-emerald-800 transition hover:bg-emerald-100">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
                <span>Ekspor CSV</span>
            </a>

            <div class="flex items-center gap-2">
                <a href="{{ route('admin.laporan') }}" class="rounded-xl border border-slate-200 px-3.5 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">Reset</a>
                <button type="submit" class="rounded-xl bg-teal-700 px-4 py-2 text-xs font-semibold text-white hover:bg-teal-800">Tampilkan Rekap</button>
            </div>
        </div>
    </form>

    {{-- Period Summary --}}
    <div class="mb-5 grid grid-cols-2 gap-3 sm:grid-cols-5">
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
        <div class="col-span-2 sm:col-span-1 rounded-xl border border-slate-200 bg-slate-50 p-3.5">
            <div class="text-xs text-slate-600">Selesai</div>
            <div class="mt-1 text-xl font-bold text-slate-800">{{ $rekap['selesai'] }}</div>
        </div>
    </div>

    {{-- Table --}}
    <div class="rounded-2xl border border-slate-200 bg-white shadow-2xs overflow-hidden">
        @if ($kunjunganList->isEmpty())
            <div class="px-6 py-14 text-center text-sm text-slate-500">
                Tidak ada data kunjungan pada periode dan filter yang dipilih.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-3.5">Tanggal</th>
                            <th class="px-5 py-3.5">Tamu &amp; Instansi</th>
                            <th class="px-5 py-3.5">Area &amp; Pihak Dituju</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5">Verifikasi</th>
                            <th class="px-5 py-3.5 text-right">Detail</th>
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
                                    <div class="font-semibold text-slate-900">{{ $item->tamu->nama }}</div>
                                    <div class="text-xs text-slate-500">{{ $item->tamu->instansi }}</div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <x-area-badge :area="$item->area_tujuan" />
                                    <div class="mt-1 text-xs text-slate-600">{{ $item->pihak_dituju }}</div>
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
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.kunjungan.show', $item) }}" class="text-xs font-semibold text-teal-700 hover:underline">Lihat &rarr;</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($kunjunganList->hasPages())
                <div class="border-t border-slate-100 px-5 py-3.5">
                    {{ $kunjunganList->links() }}
                </div>
            @endif
        @endif
    </div>
</x-layouts.panel>
