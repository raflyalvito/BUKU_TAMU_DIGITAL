<x-layouts.panel title="Beranda Rekap Admin">
    {{-- Top Metrics --}}
    <div class="mb-6 grid grid-cols-2 gap-3 sm:grid-cols-4 sm:gap-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-2xs sm:p-5">
            <div class="text-xs font-medium text-slate-500">Kunjungan Hari Ini</div>
            <div class="mt-2 text-2xl font-bold text-slate-900">{{ $statistik['kunjungan_hari_ini'] }}</div>
            <div class="mt-1 text-xs text-amber-700">{{ $statistik['menunggu_hari_ini'] }} menunggu verifikasi</div>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-2xs sm:p-5">
            <div class="text-xs font-medium text-slate-500">Total Bulan Ini</div>
            <div class="mt-2 text-2xl font-bold text-slate-900">{{ $statistik['kunjungan_bulan_ini'] }}</div>
            <div class="mt-1 text-xs text-slate-500">{{ now()->translatedFormat('F Y') }}</div>
        </div>
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50/40 p-4 shadow-2xs sm:p-5">
            <div class="text-xs font-medium text-emerald-800">Disetujui / Ditolak (Bulan Ini)</div>
            <div class="mt-2 flex items-baseline gap-2">
                <span class="text-2xl font-bold text-emerald-900">{{ $statistik['disetujui_bulan_ini'] }}</span>
                <span class="text-sm font-semibold text-rose-700">/ {{ $statistik['ditolak_bulan_ini'] }} ditolak</span>
            </div>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-2xs sm:p-5">
            <div class="text-xs font-medium text-slate-500">Petugas &amp; Pos Aktif</div>
            <div class="mt-2 text-2xl font-bold text-slate-900">{{ $statistik['petugas_aktif'] }} <span class="text-sm font-normal text-slate-500">petugas</span></div>
            <div class="mt-1 text-xs text-slate-500">{{ $statistik['pos_aktif'] }} pos aktif</div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        {{-- Distribusi Area --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs h-fit">
            <h3 class="text-sm font-bold text-slate-900">Distribusi Area (Bulan Ini)</h3>
            <p class="mt-0.5 text-xs text-slate-500">Perbandingan tujuan kunjungan bulan berjalan.</p>
            @php
                $totalArea = max(1, array_sum($perArea));
                $areas = [
                    'Area Operasional' => 'bg-amber-500',
                    'Office' => 'bg-teal-600',
                    'Camp' => 'bg-indigo-500',
                ];
            @endphp
            <div class="mt-5 space-y-4">
                @foreach ($areas as $namaArea => $barColor)
                    @php
                        $jumlah = $perArea[$namaArea] ?? 0;
                        $persen = round(($jumlah / $totalArea) * 100);
                    @endphp
                    <div>
                        <div class="flex items-center justify-between text-xs font-medium text-slate-700">
                            <span>{{ $namaArea }}</span>
                            <span class="font-bold text-slate-900">{{ $jumlah }}</span>
                        </div>
                        <div class="mt-1.5 h-2.5 w-full overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full rounded-full {{ $barColor }}" style="width: {{ $jumlah > 0 ? max(6, $persen) : 0 }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Kunjungan Terbaru --}}
        <div class="lg:col-span-2 rounded-2xl border border-slate-200 bg-white shadow-2xs overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Kunjungan Terbaru</h3>
                    <p class="text-xs text-slate-500">Pemantauan kedatangan dan status verifikasi terkini.</p>
                </div>
                <a href="{{ route('admin.laporan') }}" class="text-xs font-semibold text-teal-700 hover:underline">
                    Buka Laporan &rarr;
                </a>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse ($kunjunganTerbaru as $item)
                    <a href="{{ route('admin.kunjungan.show', $item) }}" class="flex flex-col gap-2 px-5 py-3.5 transition hover:bg-slate-50 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-sm font-semibold text-slate-900">{{ $item->tamu->nama }}</span>
                                <x-area-badge :area="$item->area_tujuan" />
                            </div>
                            <div class="mt-0.5 text-xs text-slate-500">
                                {{ $item->tamu->instansi }} · {{ $item->tanggal_kunjungan->format('d/m/Y') }}
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <x-status-badge :status="$item->status" :kedaluwarsa="$item->isKedaluwarsa()" />
                            <span class="text-xs font-semibold text-teal-700">&rarr;</span>
                        </div>
                    </a>
                @empty
                    <div class="px-6 py-12 text-center text-sm text-slate-500">Belum ada data kunjungan.</div>
                @endforelse
            </div>
        </div>
    </div>
</x-layouts.panel>
