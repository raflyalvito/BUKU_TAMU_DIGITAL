<x-layouts.panel title="Detail & Verifikasi Tamu">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
        <a href="{{ route('petugas.tamu') }}" class="inline-flex min-h-9 items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-teal-700">
            &larr; Kembali ke Daftar Tamu
        </a>
        <span class="rounded-lg bg-white px-2.5 py-1 font-mono text-xs font-bold uppercase text-slate-600 ring-1 ring-slate-200">{{ \Illuminate\Support\Str::upper($kunjungan->kode_qr) }}</span>
    </div>

    {{-- Scan Result Context Banner (FR-11 & FR-12) --}}
    @if (session('scan_pesan'))
        @php
            $kondisi = session('scan_kondisi');
            $bannerClass = $kondisi === 'valid'
                ? 'border-emerald-200 bg-emerald-50 text-emerald-900'
                : 'border-amber-200 bg-amber-50 text-amber-900';
        @endphp
        <div class="mb-4 rounded-2xl border p-4 text-xs font-medium leading-relaxed sm:mb-5 sm:text-sm {{ $bannerClass }}">
            {{ session('scan_pesan') }}
        </div>
    @endif

    {{-- Mobile Quick Verification CTA (for Area Ops Officers) --}}
    @if ($user->isPetugasAreaOperasional() && $kunjungan->bisaDiverifikasi())
        <div class="mb-4 flex flex-col gap-3 rounded-2xl border border-amber-300 bg-amber-50/90 p-4 shadow-xs lg:hidden">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-amber-800">Menunggu Verifikasi</p>
                <p class="mt-0.5 text-xs text-amber-900">Cocokkan identitas fisik tamu lalu tentukan keputusan akses.</p>
            </div>
            <button type="button" data-open-verifikasi
                    class="inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-xl bg-red-700 px-4 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-red-800">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                <span>Verifikasi Kunjungan Sekarang</span>
            </button>
        </div>
    @endif

    <div class="grid grid-cols-1 gap-5 lg:grid-cols-3 lg:gap-6">
        {{-- Left Column: Guest & Visit Details --}}
        <div class="space-y-5 lg:col-span-2 lg:space-y-6">
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-2xs sm:p-6">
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

                <dl class="mt-4 grid grid-cols-1 gap-3 text-sm sm:mt-5 sm:grid-cols-2 sm:gap-4">
                    <div class="rounded-xl bg-slate-50 p-3.5">
                        <dt class="text-xs font-medium text-slate-500">Nomor Identitas (KTP/SIM)</dt>
                        <dd class="mt-1 break-all font-mono font-semibold text-slate-900">{{ \Illuminate\Support\Str::upper($kunjungan->tamu->nomor_identitas) }}</dd>
                    </div>
                    <div class="rounded-xl bg-slate-50 p-3.5">
                        <dt class="text-xs font-medium text-slate-500">Nomor HP / WhatsApp</dt>
                        <dd class="mt-1 font-semibold text-slate-900">{{ \Illuminate\Support\Str::upper($kunjungan->tamu->nomor_hp) }}</dd>
                    </div>
                    <div class="rounded-xl bg-slate-50 p-3.5">
                        <dt class="text-xs font-medium text-slate-500">Tanggal Kunjungan</dt>
                        <dd class="mt-1 font-semibold text-slate-900">{{ $kunjungan->tanggal_kunjungan->translatedFormat('d F Y') }}</dd>
                    </div>
                    <div class="rounded-xl bg-slate-50 p-3.5">
                        <dt class="text-xs font-medium text-slate-500">Pihak yang Dituju</dt>
                        <dd class="mt-1 break-words font-semibold text-slate-900">{{ \Illuminate\Support\Str::upper($kunjungan->pihak_dituju) }}</dd>
                    </div>
                    <div class="rounded-xl bg-slate-50 p-3.5 sm:col-span-2">
                        <dt class="text-xs font-medium text-slate-500">Tujuan / Keperluan Kunjungan</dt>
                        <dd class="mt-1 break-words leading-relaxed text-slate-800">{{ \Illuminate\Support\Str::upper($kunjungan->tujuan) }}</dd>
                    </div>
                    <div class="rounded-xl bg-slate-50 p-3.5">
                        <dt class="text-xs font-medium text-slate-500">Waktu Terdaftar</dt>
                        <dd class="mt-1 text-slate-800">{{ $kunjungan->waktu_dibuat?->format('d/m/Y H:i') }} WIB</dd>
                    </div>
                    @if ($kunjungan->memerlukanVerifikasiOperasional())
                        <div class="rounded-xl bg-slate-50 p-3.5">
                            <dt class="text-xs font-medium text-slate-500">Keluar Area Operasional (Tahap 1)</dt>
                            <dd class="mt-1 text-slate-800">
                                @if ($kunjungan->waktu_keluar_operasional)
                                    {{ $kunjungan->waktu_keluar_operasional->format('d/m/Y H:i') }} WIB
                                    <span class="block text-[11px] text-slate-500">
                                        {{ $kunjungan->petugasKeluarOperasional ? 'Oleh '.$kunjungan->petugasKeluarOperasional->nama : 'Otomatis saat check-out Main Gate' }}
                                    </span>
                                @else
                                    <span class="text-slate-500">Belum tercatat keluar operasional</span>
                                @endif
                            </dd>
                        </div>
                    @endif
                    <div class="rounded-xl bg-slate-50 p-3.5">
                        <dt class="text-xs font-medium text-slate-500">Check-out Final (Main Gate)</dt>
                        <dd class="mt-1 text-slate-800">
                            @if ($kunjungan->waktu_selesai)
                                {{ $kunjungan->waktu_selesai->format('d/m/Y H:i') }} WIB
                                <span class="block text-[11px] text-slate-500">Oleh {{ $kunjungan->petugasSelesai?->nama ?? '-' }}</span>
                            @else
                                <span class="text-slate-500">Belum check-out</span>
                            @endif
                        </dd>
                    </div>
                </dl>
            </div>

            {{-- Redirect Panel: Office / Camp -> Area Operasional --}}
            @if ($kunjungan->bisaDialihkanKeOperasional())
                <div class="rounded-2xl border border-amber-200 bg-amber-50/50 p-5 shadow-2xs sm:p-6">
                    <h3 class="text-base font-bold text-slate-900">Alihkan Tujuan ke Area Operasional</h3>
                    <p class="mt-1 text-xs leading-relaxed text-slate-600">
                        Tamu ini awalnya terdaftar menuju <strong>{{ $kunjungan->area_tujuan }}</strong>. Jika tamu diarahkan masuk ke <strong>Area Operasional</strong>, alihkan tujuan kunjungan ini tanpa perlu mendaftar ulang.
                    </p>

                    <form id="form-alihkan-operasional" action="{{ route('petugas.kunjungan.alihkan_operasional', $kunjungan) }}" method="POST" class="mt-4 space-y-3">
                        @csrf
                        <div>
                            <label for="catatan_pengalihan" class="block text-xs font-semibold text-slate-700">Alasan / Catatan Pengalihan (Opsional)</label>
                            <input type="text" id="catatan_pengalihan" name="catatan_pengalihan"
                                   placeholder="Contoh: Diarahkan oleh pihak yang dituju ke fasilitas operasional"
                                   class="mt-1 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-base text-slate-900 placeholder:text-slate-400 focus:border-teal-600 focus:outline-none sm:py-2 sm:text-sm">
                        </div>
                        <button type="button"
                                data-modal-trigger="form-alihkan-operasional"
                                data-modal-eyebrow="Pengalihan Tujuan"
                                data-modal-title="Alihkan ke Area Operasional"
                                data-modal-message="Tujuan kunjungan akan diubah dari {{ $kunjungan->area_tujuan }} menjadi Area Operasional agar dapat diverifikasi oleh Pos Area Operasional."
                                data-modal-callout-type="warning"
                                data-modal-confirm="Ya, Alihkan Sekarang"
                                data-modal-tone="teal"
                                class="inline-flex min-h-[42px] items-center justify-center gap-2 rounded-xl bg-teal-700 px-4 py-2 text-xs font-semibold text-white transition hover:bg-teal-800">
                            Alihkan ke Area Operasional
                        </button>
                    </form>
                </div>
            @endif


            {{-- Verification History Timeline (FR-13) --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs sm:p-6">
                <h3 class="text-base font-bold text-slate-900">Riwayat Verifikasi Antarpos</h3>
                @if ($kunjungan->verifikasi->isEmpty())
                    <p class="mt-2 text-sm text-slate-500">Belum ada catatan verifikasi untuk kunjungan ini.</p>
                @else
                    <div class="mt-4 space-y-4">
                        @foreach ($kunjungan->verifikasi as $verif)
                            <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex items-center gap-2">
                                        <x-status-badge :status="$verif->keputusan" />
                                        <span class="text-sm font-semibold text-slate-900">{{ $verif->pos?->nama_pos ?? '-' }}</span>
                                    </div>
                                    <span class="text-xs text-slate-500">{{ $verif->waktu?->format('d/m/Y H:i') }} WIB</span>
                                </div>
                                <div class="mt-2 text-xs text-slate-600">
                                    Petugas: <strong class="text-slate-800">{{ $verif->user?->nama ?? '-' }}</strong>
                                </div>
                                @if ($verif->catatan)
                                    <div class="mt-2 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-slate-700">
                                        "{{ $verif->catatan }}"
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- Right Column: Verification, QR Pass & Check-out --}}
        <div class="space-y-5 lg:space-y-6">
            @if ($user->isPetugasAreaOperasional() && $kunjungan->bisaDiverifikasi())
                <div class="hidden rounded-2xl border border-amber-200 bg-amber-50/70 p-5 shadow-2xs lg:block">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-amber-800">Keputusan Akses</div>
                    <h3 class="mt-1 text-sm font-bold text-slate-900">Verifikasi Area Operasional</h3>
                    <p class="mt-1 text-xs leading-relaxed text-slate-600">
                        Periksa kesesuaian identitas fisik tamu sebelum menyetujui atau menolak akses masuk.
                    </p>
                    <button type="button" id="btn-buka-verifikasi" data-open-verifikasi
                            class="mt-4 inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-xl bg-red-700 px-4 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-red-800">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                        <span>Verifikasi Kunjungan</span>
                    </button>
                </div>
            @endif

            <div class="rounded-2xl border border-slate-200 bg-white p-5 text-center shadow-2xs">
                <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">QR Code Kunjungan</div>
                <div class="mt-4 inline-flex rounded-2xl border border-slate-200 bg-white p-3">
                    {!! $qrSvg !!}
                </div>
                <div class="mt-3 font-mono text-sm font-bold tracking-wider text-slate-900">{{ \Illuminate\Support\Str::upper($kunjungan->kode_qr) }}</div>
                <div class="mt-4 flex flex-col gap-2">
                    <a href="{{ route('pendaftaran.sukses', $kunjungan->kode_qr) }}" target="_blank"
                       class="inline-flex min-h-[40px] items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                        Buka / Cetak Visitor Card
                    </a>
                </div>
            </div>

            {{-- Check-out Tahap 1 (Pos Area Operasional) --}}
            @if ($user->isPetugasAreaOperasional() && $kunjungan->memerlukanVerifikasiOperasional() && $kunjungan->status === 'Disetujui')
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
                    <h3 class="text-sm font-bold text-slate-900">Keluar Area Operasional (Tahap 1)</h3>
                    @if ($kunjungan->bisaKeluarOperasional())
                        <p class="mt-1 text-xs text-slate-500">
                            Catat saat tamu meninggalkan fasilitas Area Operasional menuju Main Gate.
                        </p>
                        <form id="form-checkout-ops" action="{{ route('petugas.kunjungan.checkout_operasional', $kunjungan) }}" method="POST" class="mt-4">
                            @csrf
                            <button type="button"
                                    data-modal-trigger="form-checkout-ops"
                                    data-modal-eyebrow="Tahap 1 · Pos Area Operasional"
                                    data-modal-title="Catat Keluar Area Operasional"
                                    data-modal-message="Tamu akan tercatat keluar dari zona Area Operasional. Check-out final tetap dilakukan saat melewati Pos Main Gate."
                                    data-modal-callout-type="info"
                                    data-modal-confirm="Ya, Catat Keluar"
                                    data-modal-tone="amber"
                                    class="inline-flex min-h-[42px] w-full items-center justify-center rounded-xl bg-amber-600 px-4 py-2 text-xs font-semibold text-white transition hover:bg-amber-700">
                                Catat Keluar Area Operasional
                            </button>
                        </form>
                    @else
                        <div class="mt-2 rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-xs text-emerald-800">
                            Sudah tercatat keluar Area Operasional pada <strong>{{ $kunjungan->waktu_keluar_operasional?->format('d/m/Y H:i') }} WIB</strong>. Menunggu Check-out Final di Main Gate.
                        </div>
                    @endif
                </div>
            @endif

            {{-- Check-out Final (Pos Main Gate) --}}
            @if ($user->isPetugasMainGate() && $kunjungan->bisaCheckOut())
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
                    <h3 class="text-sm font-bold text-slate-900">Check-out Final (Main Gate)</h3>
                    @if ($kunjungan->isKedaluwarsa())
                        <div class="mt-2 rounded-xl border border-amber-200 bg-amber-50 p-3 text-xs text-amber-800">
                            Catatan: Jadwal kunjungan tercatat pada <strong>{{ $kunjungan->tanggal_kunjungan->translatedFormat('d F Y') }}</strong> (sudah lewat). Check-out final tetap dapat dilakukan jika tamu baru meninggalkan area.
                        </div>
                    @endif
                    @if ($kunjungan->memerlukanVerifikasiOperasional() && $kunjungan->status === 'Disetujui' && ! $kunjungan->sudahKeluarOperasional())
                        <div class="mt-2 rounded-xl border border-amber-200 bg-amber-50 p-3 text-xs text-amber-800">
                            Perhatian: Tamu belum tercatat keluar dari Pos Area Operasional, namun tetap dapat diselesaikan jika tamu langsung keluar.
                        </div>
                    @elseif (! $kunjungan->isKedaluwarsa())
                        <p class="mt-1 text-xs text-slate-500">
                            Tandai tamu keluar dari kawasan PCJL Site BGP agar status berubah menjadi <strong>Selesai</strong>.
                        </p>
                    @endif
                    <form id="form-checkout-final" action="{{ route('petugas.kunjungan.checkout', $kunjungan) }}" method="POST" class="mt-4">
                        @csrf
                        @php
                            $belumOpsDetail = $kunjungan->memerlukanVerifikasiOperasional() && $kunjungan->status === 'Disetujui' && ! $kunjungan->sudahKeluarOperasional();
                        @endphp
                        <button type="button"
                                data-modal-trigger="form-checkout-final"
                                data-modal-eyebrow="Check-out Final · Pos Main Gate"
                                data-modal-title="Selesaikan Kunjungan Tamu"
                                data-modal-message="{{ $belumOpsDetail ? 'Tamu belum di-scan keluar di Pos Area Operasional. Waktu keluar operasional akan otomatis disamakan dengan jam check-out Main Gate.' : 'Tamu akan ditandai telah meninggalkan kawasan PCJL Site BGP dan status kunjungan diperbarui menjadi Selesai.' }}"
                                data-modal-callout-type="{{ $belumOpsDetail || $kunjungan->isKedaluwarsa() ? 'warning' : 'info' }}"
                                data-modal-confirm="Selesaikan Check-out"
                                data-modal-tone="dark"
                                class="inline-flex min-h-[42px] w-full items-center justify-center rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white transition hover:bg-slate-800">
                            Check-out Final (Selesai)
                        </button>
                    </form>
                </div>
            @elseif ($user->isPetugasMainGate() && $kunjungan->isBelumBerlaku() && in_array($kunjungan->status, ['Terdaftar', 'Disetujui'], true))
                <div class="rounded-2xl border border-amber-200 bg-amber-50/70 p-5 shadow-2xs">
                    <h3 class="text-sm font-bold text-slate-900">Check-out Final Belum Tersedia</h3>
                    <p class="mt-1 text-xs leading-relaxed text-amber-900">
                        Jadwal kunjungan tercatat untuk tanggal <strong>{{ $kunjungan->tanggal_kunjungan->translatedFormat('d F Y') }}</strong>. Check-out hanya dapat dilakukan mulai tanggal kunjungan tiba.
                    </p>
                </div>
            @endif
        </div>
    </div>

    @push('modals')
    {{-- Modern Confirmation Modal (Zero Native Browser Popups) --}}
    @if ($user->isPetugasAreaOperasional() && $kunjungan->bisaDiverifikasi())
        <div id="modal-verifikasi" class="fixed inset-0 z-[70] hidden items-center justify-center overflow-y-auto p-4 sm:p-6" role="dialog" aria-modal="true" aria-labelledby="verifikasi-title">
            <div id="modal-verifikasi-backdrop" class="fixed inset-0 bg-slate-950/55 backdrop-blur-sm"></div>
            <div class="modal-panel relative z-10 my-auto flex max-h-[calc(100dvh-3rem)] sm:max-h-[calc(100dvh-4rem)] w-full max-w-lg flex-col overflow-hidden rounded-3xl border border-white/80 bg-white shadow-2xl shadow-slate-950/25">
                <div class="shrink-0 bg-slate-950 px-5 py-5 text-white sm:px-6">
                    <div class="flex items-start justify-between gap-4"><div><p class="text-xs font-bold uppercase tracking-[.15em] text-amber-300">Keputusan akses</p><h3 id="verifikasi-title" class="mt-1 text-lg font-bold">Verifikasi Area Operasional</h3><p class="mt-1 text-sm uppercase text-slate-300">{{ \Illuminate\Support\Str::upper($kunjungan->tamu->nama) }} · {{ \Illuminate\Support\Str::upper($kunjungan->kode_qr) }}</p></div><button type="button" id="modal-verifikasi-close" class="rounded-xl p-2 text-slate-300 transition hover:bg-white/10 hover:text-white" aria-label="Tutup dialog"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="m6 6 12 12M18 6 6 18" /></svg></button></div>
                </div>
                <form id="form-verifikasi" action="{{ route('petugas.kunjungan.verifikasi', $kunjungan) }}" method="POST" class="flex min-h-0 flex-1 flex-col">
                    @csrf
                    <div class="flex-1 overflow-y-auto p-5 sm:p-6">
                    <div class="rounded-2xl border border-slate-200 bg-stone-50 p-3.5 text-sm"><div class="font-bold text-slate-900">Periksa identitas fisik terlebih dahulu</div><p class="mt-1 text-xs leading-relaxed text-slate-600">Pastikan nama dan nomor identitas pada sistem sesuai dengan dokumen tamu sebelum melanjutkan.</p></div>
                    <div class="mt-4"><label for="catatan" class="block text-sm font-semibold text-slate-800">Catatan / alasan</label><p class="mt-0.5 text-xs text-slate-500">Wajib diisi jika kunjungan ditolak.</p><textarea id="catatan" name="catatan" rows="3" placeholder="Contoh: Identitas sesuai dan APD lengkap..." class="mt-2 block w-full rounded-2xl border border-slate-300 bg-white px-3.5 py-2.5 text-base text-slate-900 placeholder:text-slate-400 focus:border-red-700 focus:ring-2 focus:ring-red-700/20 focus:outline-none sm:text-sm">{{ old('catatan') }}</textarea><p id="error-catatan-tolak" class="mt-1.5 hidden text-xs font-semibold text-rose-600">Alasan penolakan wajib diisi terlebih dahulu.</p></div>
                    </div>
                    <div class="shrink-0 grid grid-cols-1 gap-2.5 border-t border-slate-100 bg-slate-50/80 px-5 py-4 sm:grid-cols-2 sm:px-6"><button type="submit" name="keputusan" value="Disetujui" class="inline-flex min-h-[46px] items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-700"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>Setujui Masuk</button><button type="submit" name="keputusan" value="Ditolak" id="btn-tolak-kunjungan" class="inline-flex min-h-[46px] items-center justify-center gap-2 rounded-xl bg-rose-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-rose-700"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>Tolak Kunjungan</button></div>
                </form>
            </div>
        </div>
    @endif

    <div id="modal-konfirmasi" class="fixed inset-0 z-[70] hidden items-center justify-center overflow-y-auto p-4 sm:p-6" role="dialog" aria-modal="true" aria-labelledby="modal-title">
        <div id="modal-backdrop" class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm transition-opacity"></div>
        <div class="modal-panel relative z-10 my-auto flex max-h-[calc(100dvh-3rem)] sm:max-h-[calc(100dvh-4rem)] w-full max-w-lg flex-col overflow-hidden rounded-3xl border border-white/80 bg-white shadow-2xl shadow-slate-950/25">
            {{-- Executive Dark Header --}}
            <div class="shrink-0 bg-slate-950 px-5 py-4 text-white sm:px-6 sm:py-5">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex items-start gap-3.5 min-w-0">
                        <div id="modal-icon-wrap" class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-400/15 text-emerald-300 ring-1 ring-inset ring-emerald-400/25">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p id="modal-eyebrow" class="text-[11px] font-bold uppercase tracking-[0.15em] text-amber-300">Konfirmasi Tindakan</p>
                            <h3 id="modal-title" class="mt-0.5 text-lg font-bold tracking-tight text-white">Konfirmasi Tindakan</h3>
                            <p class="mt-0.5 truncate text-xs font-medium uppercase text-slate-300">{{ \Illuminate\Support\Str::upper($kunjungan->tamu->nama) }} · {{ \Illuminate\Support\Str::upper($kunjungan->kode_qr) }}</p>
                        </div>
                    </div>
                    <button type="button" id="modal-x"
                            class="rounded-xl p-2 text-slate-300 transition hover:bg-white/10 hover:text-white"
                            aria-label="Tutup dialog">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Guest Pass Summary & Callout --}}
            <div class="flex-1 space-y-4 overflow-y-auto p-5 sm:p-6">
                <div class="rounded-2xl border border-slate-200 bg-stone-50/80 p-4">
                    <div class="flex items-start justify-between gap-3 border-b border-slate-200/80 pb-3">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold text-slate-900">{{ \Illuminate\Support\Str::upper($kunjungan->tamu->nama) }}</p>
                            <p class="truncate text-xs text-slate-500">{{ \Illuminate\Support\Str::upper($kunjungan->tamu->instansi) }}</p>
                        </div>
                        <span class="shrink-0 rounded-lg bg-white px-2.5 py-1 font-mono text-[11px] font-bold tracking-wide text-slate-700 ring-1 ring-slate-200">{{ \Illuminate\Support\Str::upper($kunjungan->kode_qr) }}</span>
                    </div>
                    <div class="mt-3 flex flex-wrap items-center gap-2">
                        <x-area-badge :area="$kunjungan->area_tujuan" />
                        <x-status-badge :status="$kunjungan->status" :kedaluwarsa="$kunjungan->isKedaluwarsa()" />
                        @if ($kunjungan->waktu_keluar_operasional)
                            <span class="rounded-lg bg-white px-2.5 py-1 text-[11px] font-medium text-slate-600 ring-1 ring-slate-200">
                                Keluar Ops: {{ $kunjungan->waktu_keluar_operasional->format('d/m/Y H:i') }}
                            </span>
                        @endif
                    </div>
                    <dl class="mt-3.5 space-y-2 border-t border-slate-200/80 pt-3 text-xs">
                        <div class="flex items-center justify-between gap-4">
                            <dt class="text-slate-500">Identitas</dt>
                            <dd class="font-mono font-semibold text-slate-800">{{ \Illuminate\Support\Str::upper($kunjungan->tamu->nomor_identitas) }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4">
                            <dt class="text-slate-500">Pihak Dituju</dt>
                            <dd class="text-right font-semibold text-slate-900">{{ \Illuminate\Support\Str::upper($kunjungan->pihak_dituju) }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-4">
                            <dt class="shrink-0 text-slate-500">Tujuan</dt>
                            <dd class="max-w-[68%] text-right leading-relaxed text-slate-700">{{ \Illuminate\Support\Str::upper($kunjungan->tujuan) }}</dd>
                        </div>
                    </dl>
                </div>

                <div id="modal-message" class="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-xs leading-relaxed text-slate-700"></div>
            </div>

            {{-- Footer --}}
            <div class="shrink-0 flex flex-col-reverse gap-2 border-t border-slate-100 bg-slate-50/80 px-5 py-4 sm:flex-row sm:justify-end sm:px-6">
                <button type="button" id="modal-cancel"
                        class="inline-flex min-h-[42px] items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-100">
                    Batal
                </button>
                <button type="button" id="modal-confirm"
                        class="inline-flex min-h-[42px] items-center justify-center rounded-xl bg-slate-900 px-5 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-slate-800 disabled:opacity-60">
                    Ya, Lanjutkan
                </button>
            </div>
        </div>
    </div>
    @endpush

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Verification modal
            const verificationModal = document.getElementById('modal-verifikasi');
            const openVerification = document.getElementById('btn-buka-verifikasi');
            const closeVerification = document.getElementById('modal-verifikasi-close');
            const verificationBackdrop = document.getElementById('modal-verifikasi-backdrop');
            const openVerificationModal = () => {
                verificationModal?.classList.remove('hidden');
                verificationModal?.classList.add('flex');
                document.body.classList.add('overflow-hidden');
                setTimeout(() => document.getElementById('catatan')?.focus(), 80);
            };
            const closeVerificationModal = () => {
                verificationModal?.classList.add('hidden');
                verificationModal?.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
                openVerification?.focus();
            };
            openVerification?.addEventListener('click', openVerificationModal);
            document.querySelectorAll('[data-open-verifikasi]').forEach((btn) => {
                if (btn !== openVerification) btn.addEventListener('click', openVerificationModal);
            });
            closeVerification?.addEventListener('click', closeVerificationModal);
            verificationBackdrop?.addEventListener('click', closeVerificationModal);

            // Inline validation for Tolak Kunjungan (no native alert)
            const btnTolak = document.getElementById('btn-tolak-kunjungan');
            const catatanEl = document.getElementById('catatan');
            const errorTolak = document.getElementById('error-catatan-tolak');

            btnTolak?.addEventListener('click', function (e) {
                if (catatanEl && !catatanEl.value.trim()) {
                    e.preventDefault();
                    errorTolak?.classList.remove('hidden');
                    catatanEl.classList.add('border-rose-400', 'ring-2', 'ring-rose-500/20');
                    catatanEl.focus();
                }
            });

            catatanEl?.addEventListener('input', function () {
                if (catatanEl.value.trim()) {
                    errorTolak?.classList.add('hidden');
                    catatanEl.classList.remove('border-rose-400', 'ring-2', 'ring-rose-500/20');
                }
            });

            // Modern Confirmation Modal
            const modal = document.getElementById('modal-konfirmasi');
            const modalEyebrow = document.getElementById('modal-eyebrow');
            const modalTitle = document.getElementById('modal-title');
            const modalMsg = document.getElementById('modal-message');
            const modalConfirm = document.getElementById('modal-confirm');
            const modalCancel = document.getElementById('modal-cancel');
            const modalX = document.getElementById('modal-x');
            const modalBackdrop = document.getElementById('modal-backdrop');
            const modalIconWrap = document.getElementById('modal-icon-wrap');

            let activeFormId = null;

            const toneClasses = {
                dark: {
                    btn: 'bg-slate-900 hover:bg-slate-800 text-white',
                    icon: 'bg-emerald-400/15 text-emerald-300 ring-emerald-400/25',
                    eyebrow: 'text-emerald-300',
                },
                amber: {
                    btn: 'bg-amber-600 hover:bg-amber-700 text-white',
                    icon: 'bg-amber-400/15 text-amber-300 ring-amber-400/25',
                    eyebrow: 'text-amber-300',
                },
                teal: {
                    btn: 'bg-teal-700 hover:bg-teal-800 text-white',
                    icon: 'bg-amber-400/15 text-amber-300 ring-amber-400/25',
                    eyebrow: 'text-amber-300',
                },
            };

            const calloutClasses = {
                warning: 'border-amber-200 bg-amber-50 text-amber-900',
                info: 'border-slate-200 bg-slate-50 text-slate-700',
            };

            function openModal(trigger) {
                activeFormId = trigger.getAttribute('data-modal-trigger');
                modalEyebrow.textContent = trigger.getAttribute('data-modal-eyebrow') || 'Konfirmasi Tindakan';
                modalTitle.textContent = trigger.getAttribute('data-modal-title') || 'Konfirmasi';
                modalMsg.textContent = trigger.getAttribute('data-modal-message') || '';
                modalConfirm.textContent = trigger.getAttribute('data-modal-confirm') || 'Ya, Lanjutkan';

                const tone = toneClasses[trigger.getAttribute('data-modal-tone') || 'dark'] || toneClasses.dark;
                modalConfirm.className = 'inline-flex min-h-[42px] items-center justify-center rounded-xl px-5 py-2 text-xs font-bold shadow-sm transition disabled:opacity-60 ' + tone.btn;
                modalIconWrap.className = 'mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl ring-1 ring-inset ' + tone.icon;
                modalEyebrow.className = 'text-[11px] font-bold uppercase tracking-[0.15em] ' + tone.eyebrow;

                const calloutType = trigger.getAttribute('data-modal-callout-type') || 'info';
                modalMsg.className = 'rounded-2xl border px-4 py-3 text-xs leading-relaxed ' + (calloutClasses[calloutType] || calloutClasses.info);

                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.classList.add('overflow-hidden');
            }

            function closeModal() {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
                activeFormId = null;
            }

            document.querySelectorAll('[data-modal-trigger]').forEach((btn) => {
                btn.addEventListener('click', () => openModal(btn));
            });

            modalConfirm?.addEventListener('click', () => {
                if (activeFormId) {
                    const form = document.getElementById(activeFormId);
                    modalConfirm.disabled = true;
                    modalConfirm.textContent = 'Memproses...';
                    form?.submit();
                }
            });

            modalX?.addEventListener('click', closeModal);
            modalCancel?.addEventListener('click', closeModal);
            modalBackdrop?.addEventListener('click', closeModal);
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && verificationModal && !verificationModal.classList.contains('hidden')) {
                    closeVerificationModal();
                }
                if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                    closeModal();
                }
            });
        });
    </script>
</x-layouts.panel>
