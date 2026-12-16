<x-layouts.panel title="Daftar Tamu">
    {{-- Search & Filter --}}
    <form method="GET" action="{{ route('petugas.tamu') }}"
          class="mb-5 rounded-2xl border border-slate-200 bg-white p-4 shadow-2xs sm:p-5">
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-5">
            <div class="sm:col-span-2">
                <label for="q" class="block text-xs font-semibold text-slate-600">Cari Nama / Instansi / Kode QR</label>
                <input type="text" id="q" name="q" value="{{ $filters['q'] }}"
                       placeholder="Ketik nama, instansi, identitas, atau PCJL-..."
                       class="mt-1 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 focus:outline-none">
            </div>

            <div>
                <label for="periode" class="block text-xs font-semibold text-slate-600">Periode</label>
                <select id="periode" name="periode"
                        onchange="document.getElementById('box-tanggal').classList.toggle('hidden', this.value !== 'tanggal')"
                        class="mt-1 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-teal-600 focus:outline-none">
                    <option value="hari_ini" @selected($filters['periode'] === 'hari_ini')>Hari Ini</option>
                    <option value="semua" @selected($filters['periode'] === 'semua')>Semua Tanggal</option>
                    <option value="tanggal" @selected($filters['periode'] === 'tanggal')>Pilih Tanggal</option>
                </select>
            </div>

            <div>
                <label for="status" class="block text-xs font-semibold text-slate-600">Status</label>
                <select id="status" name="status"
                        class="mt-1 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-teal-600 focus:outline-none">
                    <option value="">Semua Status</option>
                    @foreach (['Terdaftar', 'Disetujui', 'Ditolak', 'Selesai'] as $st)
                        <option value="{{ $st }}" @selected($filters['status'] === $st)>{{ $st }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="area_tujuan" class="block text-xs font-semibold text-slate-600">Area Tujuan</label>
                <select id="area_tujuan" name="area_tujuan"
                        class="mt-1 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-teal-600 focus:outline-none">
                    <option value="">Semua Area</option>
                    @foreach (['Office', 'Camp', 'Area Operasional'] as $area)
                        <option value="{{ $area }}" @selected($filters['area_tujuan'] === $area)>{{ $area }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mt-3 flex flex-wrap items-center justify-between gap-3">
            <div id="box-tanggal" class="{{ $filters['periode'] === 'tanggal' ? '' : 'hidden' }} flex items-center gap-2">
                <label for="tanggal" class="text-xs font-semibold text-slate-600">Tanggal:</label>
                <input type="date" id="tanggal" name="tanggal" value="{{ $filters['tanggal'] }}"
                       class="rounded-xl border border-slate-300 px-3 py-1.5 text-sm text-slate-900">
            </div>

            <div class="ml-auto flex items-center gap-2">
                <a href="{{ route('petugas.tamu') }}"
                   class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                    Reset
                </a>
                <button type="submit"
                        class="rounded-xl bg-teal-700 px-4 py-2 text-xs font-semibold text-white transition hover:bg-teal-800">
                    Terapkan Filter
                </button>
            </div>
        </div>
    </form>

    {{-- List / Table --}}
    <div class="rounded-2xl border border-slate-200 bg-white shadow-2xs overflow-hidden">
        @if ($kunjunganList->isEmpty())
            <div class="px-6 py-14 text-center">
                <p class="text-sm font-semibold text-slate-700">Tidak ada data tamu ditemukan</p>
                <p class="mt-1 text-xs text-slate-500">Coba ubah kata kunci pencarian atau pilih periode "Semua Tanggal".</p>
            </div>
        @else
            {{-- Desktop Table --}}
            <div class="hidden md:block overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-3.5">Tamu &amp; Instansi</th>
                            <th class="px-5 py-3.5">Area &amp; Tujuan</th>
                            <th class="px-5 py-3.5">Tanggal</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach ($kunjunganList as $item)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="px-5 py-3.5">
                                    <div class="font-semibold text-slate-900">{{ $item->tamu->nama }}</div>
                                    <div class="text-xs text-slate-500">{{ $item->tamu->instansi }} · {{ $item->tamu->nomor_hp }}</div>
                                    <div class="mt-0.5 font-mono text-[11px] text-slate-400">{{ $item->kode_qr }}</div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <x-area-badge :area="$item->area_tujuan" />
                                    <div class="mt-1 text-xs font-medium text-slate-700">{{ $item->pihak_dituju }}</div>
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap text-xs text-slate-600">
                                    <div class="font-medium text-slate-800">{{ $item->tanggal_kunjungan->format('d/m/Y') }}</div>
                                    <div>Daftar {{ $item->waktu_dibuat?->format('H:i') }}</div>
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <x-status-badge :status="$item->status" :kedaluwarsa="$item->isKedaluwarsa()" />
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    <a href="{{ route('petugas.kunjungan.show', $item) }}"
                                       class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:border-teal-300 hover:text-teal-700">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile Card List --}}
            <div class="divide-y divide-slate-100 md:hidden">
                @foreach ($kunjunganList as $item)
                    <a href="{{ route('petugas.kunjungan.show', $item) }}" class="block p-4 hover:bg-slate-50">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <div class="font-semibold text-slate-900">{{ $item->tamu->nama }}</div>
                                <div class="text-xs text-slate-500">{{ $item->tamu->instansi }}</div>
                            </div>
                            <x-status-badge :status="$item->status" :kedaluwarsa="$item->isKedaluwarsa()" />
                        </div>
                        <div class="mt-2.5 flex flex-wrap items-center gap-2 text-xs text-slate-600">
                            <x-area-badge :area="$item->area_tujuan" />
                            <span>&bull;</span>
                            <span>{{ $item->pihak_dituju }}</span>
                            <span>&bull;</span>
                            <span>{{ $item->tanggal_kunjungan->format('d/m/Y') }}</span>
                        </div>
                    </a>
                @endforeach
            </div>

            @if ($kunjunganList->hasPages())
                <div class="border-t border-slate-100 px-5 py-3.5">
                    {{ $kunjunganList->links() }}
                </div>
            @endif
        @endif
    </div>
</x-layouts.panel>
