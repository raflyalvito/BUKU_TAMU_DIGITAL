<x-layouts.panel title="Detail Kunjungan">
    <div class="mb-4 flex items-center justify-between">
        <a href="{{ route('admin.laporan') }}" class="text-xs font-semibold text-slate-600 hover:text-teal-700">
            &larr; Kembali ke Laporan
        </a>
        <span class="font-mono text-xs font-bold text-slate-500">{{ $kunjungan->kode_qr }}</span>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs sm:p-6">
            <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 pb-4">
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="text-xl font-bold text-slate-900">{{ $kunjungan->tamu->nama }}</h2>
                        <x-area-badge :area="$kunjungan->area_tujuan" />
                    </div>
                    <p class="text-sm text-slate-500">{{ $kunjungan->tamu->instansi }}</p>
                    @if ($kunjungan->area_awal)
                        <p class="mt-1 text-xs font-medium text-amber-700">
                            Dialihkan dari tujuan awal <strong>{{ $kunjungan->area_awal }}</strong>
                            @if ($kunjungan->catatan_pengalihan)
                                · "{{ $kunjungan->catatan_pengalihan }}"
                            @endif
                        </p>
                    @endif
                </div>
                <x-status-badge :status="$kunjungan->status" :kedaluwarsa="$kunjungan->isKedaluwarsa()" />
            </div>

            <dl class="mt-5 grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                <div class="rounded-xl bg-slate-50 p-3.5">
                    <dt class="text-xs font-medium text-slate-500">Nomor Identitas</dt>
                    <dd class="mt-1 font-mono font-semibold text-slate-900">{{ $kunjungan->tamu->nomor_identitas }}</dd>
                </div>
                <div class="rounded-xl bg-slate-50 p-3.5">
                    <dt class="text-xs font-medium text-slate-500">Nomor HP</dt>
                    <dd class="mt-1 font-semibold text-slate-900">{{ $kunjungan->tamu->nomor_hp }}</dd>
                </div>
                <div class="rounded-xl bg-slate-50 p-3.5">
                    <dt class="text-xs font-medium text-slate-500">Tanggal Kunjungan</dt>
                    <dd class="mt-1 font-semibold text-slate-900">{{ $kunjungan->tanggal_kunjungan->translatedFormat('d F Y') }}</dd>
                </div>
                <div class="rounded-xl bg-slate-50 p-3.5">
                    <dt class="text-xs font-medium text-slate-500">Pihak Dituju</dt>
                    <dd class="mt-1 font-semibold text-slate-900">{{ $kunjungan->pihak_dituju }}</dd>
                </div>
                <div class="rounded-xl bg-slate-50 p-3.5 sm:col-span-2">
                    <dt class="text-xs font-medium text-slate-500">Tujuan Kunjungan</dt>
                    <dd class="mt-1 text-slate-800">{{ $kunjungan->tujuan }}</dd>
                </div>
                <div class="rounded-xl bg-slate-50 p-3.5">
                    <dt class="text-xs font-medium text-slate-500">Waktu Daftar</dt>
                    <dd class="mt-1 text-slate-800">{{ $kunjungan->waktu_dibuat?->format('d/m/Y H:i') }} WIB</dd>
                </div>
                @if ($kunjungan->memerlukanVerifikasiOperasional())
                    <div class="rounded-xl bg-slate-50 p-3.5">
                        <dt class="text-xs font-medium text-slate-500">Keluar Area Operasional</dt>
                        <dd class="mt-1 text-slate-800">
                            @if ($kunjungan->waktu_keluar_operasional)
                                {{ $kunjungan->waktu_keluar_operasional->format('d/m/Y H:i') }} WIB ({{ $kunjungan->petugasKeluarOperasional?->nama ?? 'Otomatis saat check-out Main Gate' }})
                            @else
                                -
                            @endif
                        </dd>
                    </div>
                @endif
                <div class="rounded-xl bg-slate-50 p-3.5">
                    <dt class="text-xs font-medium text-slate-500">Waktu Check-out Final</dt>
                    <dd class="mt-1 text-slate-800">
                        {{ $kunjungan->waktu_selesai ? $kunjungan->waktu_selesai->format('d/m/Y H:i').' WIB ('.($kunjungan->petugasSelesai?->nama ?? '-').')' : '-' }}
                    </dd>
                </div>
            </dl>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs sm:p-6">
            <h3 class="text-base font-bold text-slate-900">Riwayat Verifikasi</h3>
            @if ($kunjungan->verifikasi->isEmpty())
                <p class="mt-3 text-sm text-slate-500">Belum ada verifikasi pos area operasional.</p>
            @else
                <div class="mt-4 space-y-3">
                    @foreach ($kunjungan->verifikasi as $verif)
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5 text-xs">
                            <div class="flex items-center justify-between gap-2">
                                <x-status-badge :status="$verif->keputusan" />
                                <span class="text-slate-500">{{ $verif->waktu?->format('d/m/Y H:i') }}</span>
                            </div>
                            <div class="mt-2 font-semibold text-slate-800">{{ $verif->pos?->nama_pos }}</div>
                            <div class="text-slate-600">Petugas: {{ $verif->user?->nama }}</div>
                            @if ($verif->catatan)
                                <div class="mt-2 rounded-lg bg-white p-2 text-slate-700 border border-slate-200">{{ $verif->catatan }}</div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-layouts.panel>
