<x-layouts.panel title="Daftar Tamu">
    <div class="mb-4 flex flex-col justify-between gap-3 sm:mb-5 sm:flex-row sm:items-end">
        <div>
            <p class="text-xs font-bold uppercase tracking-[.14em] text-red-700">Monitoring kunjungan hari ini</p>
            <p class="mt-1 text-xs text-slate-600 sm:text-sm">Cari tamu hari ini dan lakukan tindakan operasional dari detail kunjungan.</p>
        </div>
        <a href="{{ route('petugas.pindai') }}" class="inline-flex min-h-[42px] w-full items-center justify-center gap-2 rounded-xl bg-red-700 px-4 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-red-800 sm:w-fit">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5Z" /></svg>
            <span>Pindai QR</span>
        </a>
    </div>

    {{-- Quick Status Filter Pills (Mobile-Friendly 1-Tap) --}}
    <div class="-mx-1 mb-4 flex items-center gap-2 overflow-x-auto px-1 pb-1">
        @php
            $statusTabs = [
                '' => 'Semua Status',
                'Terdaftar' => 'Terdaftar',
                'Disetujui' => 'Disetujui',
                'Ditolak' => 'Ditolak',
                'Selesai' => 'Selesai',
            ];
        @endphp
        @foreach ($statusTabs as $val => $label)
            @php $activeTab = $filters['status'] === $val; @endphp
            <a href="{{ route('petugas.tamu', array_filter(['q' => $filters['q'], 'area_tujuan' => $filters['area_tujuan'], 'status' => $val])) }}"
               class="shrink-0 rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ $activeTab ? 'bg-slate-900 text-white shadow-xs' : 'border border-slate-200 bg-white text-slate-600 hover:bg-slate-50' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    {{-- Search & Filter --}}
    <form method="GET" action="{{ route('petugas.tamu') }}"
          class="mb-5 rounded-3xl border border-slate-200 bg-white p-4 shadow-xl shadow-slate-950/[.05] sm:p-5">
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
            <div>
                <label for="q" class="block text-xs font-semibold text-slate-600">Cari Nama / Instansi / Kode QR</label>
                <input type="text" id="q" name="q" value="{{ $filters['q'] }}"
                       placeholder="Ketik nama, instansi, identitas, atau PCJL-..."
                       class="mt-1 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-base text-slate-900 placeholder:text-slate-400 focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 focus:outline-none sm:py-2 sm:text-sm">
            </div>

            <div>
                <label for="status" class="block text-xs font-semibold text-slate-600">Status</label>
                <select id="status" name="status"
                        class="mt-1 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-base text-slate-900 focus:border-teal-600 focus:outline-none sm:py-2 sm:text-sm">
                    <option value="">Semua Status</option>
                    @foreach (['Terdaftar', 'Disetujui', 'Ditolak', 'Selesai'] as $st)
                        <option value="{{ $st }}" @selected($filters['status'] === $st)>{{ $st }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="area_tujuan" class="block text-xs font-semibold text-slate-600">Area Tujuan</label>
                <select id="area_tujuan" name="area_tujuan"
                        class="mt-1 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-base text-slate-900 focus:border-teal-600 focus:outline-none sm:py-2 sm:text-sm">
                    <option value="">Semua Area</option>
                    @foreach (['Office', 'Camp', 'Area Operasional'] as $area)
                        <option value="{{ $area }}" @selected($filters['area_tujuan'] === $area)>{{ $area }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mt-3 flex items-center justify-end gap-2">
            <a href="{{ route('petugas.tamu') }}"
               class="inline-flex min-h-[40px] items-center rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                Reset
            </a>
            <button type="submit"
                    class="inline-flex min-h-[40px] items-center rounded-xl bg-teal-700 px-4 py-2 text-xs font-semibold text-white transition hover:bg-teal-800">
                Terapkan Filter
            </button>
        </div>
    </form>

    {{-- List / Table --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xs">
        <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3.5 sm:px-5">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Daftar Kunjungan</h2>
                <p class="mt-0.5 text-xs text-slate-500">{{ $kunjunganList->total() }} data ditemukan</p>
            </div>
            <span class="rounded-full bg-stone-100 px-3 py-1 text-[11px] font-bold text-slate-600">Hari ini</span>
        </div>
        @if ($kunjunganList->isEmpty())
            <div class="px-6 py-14 text-center">
                <p class="text-sm font-semibold text-slate-700">Tidak ada data tamu ditemukan</p>
                <p class="mt-1 text-xs text-slate-500">Coba ubah kata kunci pencarian atau filter status dan area tujuan.</p>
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
                            @php
                                $needsAction = $item->memerlukanVerifikasiOperasional() && $item->status === 'Terdaftar' && ! $item->isKedaluwarsa();
                            @endphp
                            <tr class="transition hover:bg-slate-50/70 {{ $needsAction ? 'bg-amber-50/25' : '' }}">
                                <td class="px-5 py-3.5 {{ $needsAction ? 'border-l-4 border-l-amber-400' : '' }}">
                                    <div class="font-semibold text-slate-900">{{ \Illuminate\Support\Str::upper($item->tamu->nama) }}</div>
                                    <div class="text-xs text-slate-500">{{ \Illuminate\Support\Str::upper($item->tamu->instansi) }} · {{ \Illuminate\Support\Str::upper($item->tamu->nomor_hp) }}</div>
                                    <div class="mt-0.5 font-mono text-[11px] text-slate-400">{{ \Illuminate\Support\Str::upper($item->kode_qr) }}</div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <x-area-badge :area="$item->area_tujuan" />
                                    <div class="mt-1 text-xs font-medium text-slate-700">{{ \Illuminate\Support\Str::upper($item->pihak_dituju) }}</div>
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
                    @php
                        $needsAction = $item->memerlukanVerifikasiOperasional() && $item->status === 'Terdaftar' && ! $item->isKedaluwarsa();
                    @endphp
                    <a href="{{ route('petugas.kunjungan.show', $item) }}"
                       class="block p-4 transition active:bg-slate-50 {{ $needsAction ? 'border-l-4 border-l-amber-400 bg-amber-50/25' : '' }}">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <div class="break-words text-sm font-bold text-slate-900">{{ \Illuminate\Support\Str::upper($item->tamu->nama) }}</div>
                                <div class="mt-0.5 break-words text-xs text-slate-500">{{ \Illuminate\Support\Str::upper($item->tamu->instansi) }}</div>
                            </div>
                            <x-status-badge :status="$item->status" :kedaluwarsa="$item->isKedaluwarsa()" class="shrink-0" />
                        </div>
                        <div class="mt-2.5 flex flex-wrap items-center gap-1.5 text-xs text-slate-600">
                            <x-area-badge :area="$item->area_tujuan" />
                            <span class="text-slate-300">&bull;</span>
                            <span class="break-words font-medium text-slate-700">{{ \Illuminate\Support\Str::upper($item->pihak_dituju) }}</span>
                        </div>
                        <div class="mt-2.5 flex items-center justify-between border-t border-slate-100 pt-2 text-[11px] text-slate-500">
                            <span class="font-mono font-semibold text-slate-600">{{ \Illuminate\Support\Str::upper($item->kode_qr) }}</span>
                            <span>Daftar {{ $item->waktu_dibuat?->format('H:i') }} WIB &rarr;</span>
                        </div>
                    </a>
                @endforeach
            </div>

            @if ($kunjunganList->hasPages())
                <div class="border-t border-slate-100 px-4 py-3.5 sm:px-5">
                    {{ $kunjunganList->links() }}
                </div>
            @endif
        @endif
    </div>
</x-layouts.panel>
