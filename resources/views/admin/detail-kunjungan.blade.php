<x-layouts.panel title="Detail Kunjungan">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
        <a href="{{ route('admin.laporan') }}" class="inline-flex min-h-9 items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-teal-700">
            &larr; Kembali ke Laporan
        </a>
        <span class="rounded-lg bg-white px-2.5 py-1 font-mono text-xs font-bold text-slate-600 ring-1 ring-slate-200">{{ $kunjungan->kode_qr }}</span>
    </div>

    <div class="grid grid-cols-1 gap-5 lg:grid-cols-3 lg:gap-6">
        <div class="lg:col-span-2 rounded-2xl border border-slate-200 bg-white p-4 shadow-2xs sm:p-6">
            <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 pb-4">
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="break-words text-lg font-bold text-slate-900 sm:text-xl">{{ \Illuminate\Support\Str::upper($kunjungan->tamu->nama) }}</h2>
                        <x-area-badge :area="$kunjungan->area_tujuan" />
                    </div>
                    <p class="mt-0.5 break-words text-xs font-medium text-slate-500 sm:text-sm">{{ \Illuminate\Support\Str::upper($kunjungan->tamu->instansi) }}</p>
                    @if ($kunjungan->area_awal)
                        <p class="mt-2 inline-flex flex-wrap items-center gap-1.5 rounded-lg bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-800 ring-1 ring-inset ring-amber-600/20">
                            Dialihkan dari tujuan awal <strong>{{ $kunjungan->area_awal }}</strong>
                            @if ($kunjungan->catatan_pengalihan)
                                · "{{ \Illuminate\Support\Str::upper($kunjungan->catatan_pengalihan) }}"
                            @endif
                        </p>
                    @endif
                </div>
                <x-status-badge :status="$kunjungan->status" :kedaluwarsa="$kunjungan->isKedaluwarsa()" class="shrink-0" />
            </div>

            @php
                $durasiText = null;
                if ($kunjungan->waktu_dibuat && $kunjungan->waktu_selesai) {
                    $diff = $kunjungan->waktu_dibuat->diff($kunjungan->waktu_selesai);
                    $parts = [];
                    if ($diff->d > 0) $parts[] = $diff->d.' hari';
                    if ($diff->h > 0) $parts[] = $diff->h.' jam';
                    if ($diff->i > 0) $parts[] = $diff->i.' mnt';
                    $durasiText = $parts ? implode(' ', $parts) : '< 1 mnt';
                }
            @endphp

            <dl class="mt-4 grid grid-cols-1 gap-3 text-sm sm:mt-5 sm:grid-cols-2 sm:gap-4">
                <div class="rounded-xl bg-slate-50 p-3.5">
                    <dt class="text-xs font-medium text-slate-500">Nomor Identitas</dt>
                    <dd class="mt-1 break-all font-mono font-semibold text-slate-900">{{ \Illuminate\Support\Str::upper($kunjungan->tamu->nomor_identitas) }}</dd>
                </div>
                <div class="rounded-xl bg-slate-50 p-3.5">
                    <dt class="text-xs font-medium text-slate-500">Nomor HP</dt>
                    <dd class="mt-1 font-semibold text-slate-900">{{ \Illuminate\Support\Str::upper($kunjungan->tamu->nomor_hp) }}</dd>
                </div>
                <div class="rounded-xl bg-slate-50 p-3.5">
                    <dt class="text-xs font-medium text-slate-500">Tanggal Kunjungan</dt>
                    <dd class="mt-1 font-semibold text-slate-900">{{ $kunjungan->tanggal_kunjungan->translatedFormat('d F Y') }}</dd>
                </div>
                <div class="rounded-xl bg-slate-50 p-3.5">
                    <dt class="text-xs font-medium text-slate-500">Pihak Dituju</dt>
                    <dd class="mt-1 break-words font-semibold text-slate-900">{{ \Illuminate\Support\Str::upper($kunjungan->pihak_dituju) }}</dd>
                </div>
                <div class="rounded-xl bg-slate-50 p-3.5 sm:col-span-2">
                    <dt class="text-xs font-medium text-slate-500">Tujuan Kunjungan</dt>
                    <dd class="mt-1 break-words leading-relaxed text-slate-800">{{ \Illuminate\Support\Str::upper($kunjungan->tujuan) }}</dd>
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
                                {{ $kunjungan->waktu_keluar_operasional->format('d/m/Y H:i') }} WIB
                                <span class="block text-[11px] text-slate-500">{{ $kunjungan->petugasKeluarOperasional?->nama ?? 'Otomatis saat check-out Main Gate' }}</span>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </dd>
                    </div>
                @endif
                <div class="rounded-xl bg-slate-50 p-3.5">
                    <dt class="text-xs font-medium text-slate-500">Waktu Check-out Final</dt>
                    <dd class="mt-1 text-slate-800">
                        @if ($kunjungan->waktu_selesai)
                            {{ $kunjungan->waktu_selesai->format('d/m/Y H:i') }} WIB
                            <span class="block text-[11px] text-slate-500">Oleh {{ $kunjungan->petugasSelesai?->nama ?? '-' }}</span>
                        @else
                            <span class="text-slate-400">-</span>
                        @endif
                    </dd>
                </div>
                @if ($durasiText)
                    <div class="rounded-xl bg-slate-50 p-3.5">
                        <dt class="text-xs font-medium text-slate-500">Total Durasi Kunjungan</dt>
                        <dd class="mt-1 font-semibold text-slate-900">{{ $durasiText }}</dd>
                    </div>
                @endif
            </dl>
        </div>

        <div class="space-y-5 lg:space-y-6">
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-2xs sm:p-6">
                <h3 class="text-base font-bold text-slate-900">Riwayat Verifikasi</h3>
                @if ($kunjungan->verifikasi->isEmpty())
                    <p class="mt-3 text-sm text-slate-500">Belum ada verifikasi pos area operasional.</p>
                @else
                    <div class="mt-4 space-y-3">
                        @foreach ($kunjungan->verifikasi as $verif)
                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5 text-xs">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <x-status-badge :status="$verif->keputusan" />
                                    <span class="text-slate-500">{{ $verif->waktu?->format('d/m/Y H:i') }} WIB</span>
                                </div>
                                <div class="mt-2 font-semibold text-slate-800">{{ $verif->pos?->nama_pos ?? '-' }}</div>
                                <div class="text-slate-600">Petugas: {{ $verif->user?->nama ?? '-' }}</div>
                                @if ($verif->catatan)
                                    <div class="mt-2 break-words rounded-lg border border-slate-200 bg-white p-2.5 text-slate-700">"{{ $verif->catatan }}"</div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-2xs sm:p-5">
                <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Tiket Digital</div>
                <p class="mt-1 text-xs text-slate-500">Lihat atau cetak ulang kartu Visitor Pass tamu ini.</p>
                <a href="{{ route('pendaftaran.sukses', $kunjungan->kode_qr) }}" target="_blank"
                   class="mt-3 inline-flex min-h-[42px] w-full items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">
                    Buka Visitor Card &rarr;
                </a>
            </div>
        </div>
    </div>
</x-layouts.panel>
