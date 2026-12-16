<x-layouts.panel title="Riwayat Kunjungan">
    {{-- Filter --}}
    <form method="GET" action="{{ route('petugas.riwayat') }}"
          class="mb-5 rounded-2xl border border-slate-200 bg-white p-4 shadow-2xs sm:p-5">
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-5">
            <div class="sm:col-span-2 lg:col-span-1">
                <label for="q" class="block text-xs font-semibold text-slate-600">Cari Tamu / QR</label>
                <input type="text" id="q" name="q" value="{{ $filters['q'] }}"
                       placeholder="Nama, instansi, QR..."
                       class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-teal-600 focus:outline-none">
            </div>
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
        </div>
        <div class="mt-3 flex justify-end gap-2">
            <a href="{{ route('petugas.riwayat') }}" class="rounded-xl border border-slate-200 px-3.5 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">Reset</a>
            <button type="submit" class="rounded-xl bg-teal-700 px-4 py-2 text-xs font-semibold text-white hover:bg-teal-800">Tampilkan</button>
        </div>
    </form>

    {{-- Table --}}
    <div class="rounded-2xl border border-slate-200 bg-white shadow-2xs overflow-hidden">
        @if ($riwayatList->isEmpty())
            <div class="px-6 py-14 text-center text-sm text-slate-500">
                Belum ada riwayat kunjungan yang sesuai filter.
            </div>
        @else
            <div class="overflow-x-auto">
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
                                    <div class="font-semibold text-slate-900">{{ $item->tamu->nama }}</div>
                                    <div class="text-xs text-slate-500">{{ $item->tamu->instansi }}</div>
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

            @if ($riwayatList->hasPages())
                <div class="border-t border-slate-100 px-5 py-3.5">
                    {{ $riwayatList->links() }}
                </div>
            @endif
        @endif
    </div>
</x-layouts.panel>
