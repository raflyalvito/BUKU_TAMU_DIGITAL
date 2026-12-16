<x-layouts.panel title="Detail & Verifikasi Tamu">
    <div class="mb-4 flex items-center justify-between">
        <a href="{{ route('petugas.tamu') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-teal-700">
            &larr; Kembali ke Daftar Tamu
        </a>
        <span class="font-mono text-xs font-bold text-slate-500">{{ $kunjungan->kode_qr }}</span>
    </div>

    {{-- Scan Result Context Banner (FR-11 & FR-12) --}}
    @if (session('scan_pesan'))
        @php
            $kondisi = session('scan_kondisi');
            $bannerClass = $kondisi === 'valid'
                ? 'border-emerald-200 bg-emerald-50 text-emerald-900'
                : 'border-amber-200 bg-amber-50 text-amber-900';
        @endphp
        <div class="mb-5 rounded-2xl border p-4 text-sm font-medium {{ $bannerClass }}">
            {{ session('scan_pesan') }}
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        {{-- Left Column: Guest & Visit Details --}}
        <div class="space-y-6 lg:col-span-2">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs sm:p-6">
                <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 pb-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="text-xl font-bold text-slate-900">{{ $kunjungan->tamu->nama }}</h2>
                            <x-area-badge :area="$kunjungan->area_tujuan" />
                        </div>
                        <p class="mt-0.5 text-sm text-slate-500">{{ $kunjungan->tamu->instansi }}</p>
                        @if ($kunjungan->area_awal)
                            <p class="mt-1.5 inline-flex items-center gap-1.5 rounded-lg bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-800 ring-1 ring-inset ring-amber-600/20">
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
                        <dt class="text-xs font-medium text-slate-500">Nomor Identitas (KTP/SIM)</dt>
                        <dd class="mt-1 font-mono font-semibold text-slate-900">{{ $kunjungan->tamu->nomor_identitas }}</dd>
                    </div>
                    <div class="rounded-xl bg-slate-50 p-3.5">
                        <dt class="text-xs font-medium text-slate-500">Nomor HP / WhatsApp</dt>
                        <dd class="mt-1 font-semibold text-slate-900">{{ $kunjungan->tamu->nomor_hp }}</dd>
                    </div>
                    <div class="rounded-xl bg-slate-50 p-3.5">
                        <dt class="text-xs font-medium text-slate-500">Tanggal Kunjungan</dt>
                        <dd class="mt-1 font-semibold text-slate-900">{{ $kunjungan->tanggal_kunjungan->translatedFormat('d F Y') }}</dd>
                    </div>
                    <div class="rounded-xl bg-slate-50 p-3.5">
                        <dt class="text-xs font-medium text-slate-500">Pihak yang Dituju</dt>
                        <dd class="mt-1 font-semibold text-slate-900">{{ $kunjungan->pihak_dituju }}</dd>
                    </div>
                    <div class="rounded-xl bg-slate-50 p-3.5 sm:col-span-2">
                        <dt class="text-xs font-medium text-slate-500">Tujuan / Keperluan Kunjungan</dt>
                        <dd class="mt-1 text-slate-800">{{ $kunjungan->tujuan }}</dd>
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
                                   class="mt-1 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-teal-600 focus:outline-none">
                        </div>
                        <button type="button"
                                data-modal-trigger="form-alihkan-operasional"
                                data-modal-title="Alihkan Tujuan ke Area Operasional?"
                                data-modal-message="Tujuan kunjungan {{ $kunjungan->tamu->nama }} akan diubah dari {{ $kunjungan->area_tujuan }} menjadi Area Operasional agar dapat diverifikasi di Pos Area Operasional."
                                data-modal-confirm="Ya, Alihkan Sekarang"
                                data-modal-tone="teal"
                                class="inline-flex min-h-[42px] items-center justify-center gap-2 rounded-xl bg-teal-700 px-4 py-2 text-xs font-semibold text-white transition hover:bg-teal-800">
                            Alihkan ke Area Operasional
                        </button>
                    </form>
                </div>
            @endif

            {{-- Verification Action Panel (Only for Area Operasional Officer) --}}
            @if ($user->isPetugasAreaOperasional())
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs sm:p-6">
                    <h3 class="text-base font-bold text-slate-900">Verifikasi Pos Area Operasional</h3>

                    @if ($kunjungan->bisaDiverifikasi())
                        <p class="mt-1 text-xs text-slate-500">
                            Pastikan nama, nomor identitas, dan keperluan tamu di depan Anda sesuai sebelum memilih keputusan.
                        </p>

                        <form id="form-verifikasi" action="{{ route('petugas.kunjungan.verifikasi', $kunjungan) }}" method="POST" class="mt-4 space-y-4">
                            @csrf
                            <div>
                                <label for="catatan" class="block text-xs font-semibold text-slate-700">
                                    Catatan / Alasan <span class="font-normal text-slate-500">(Wajib diisi bila memilih Tolak)</span>
                                </label>
                                <textarea id="catatan" name="catatan" rows="3"
                                          placeholder="Contoh: Identitas sesuai, APD lengkap. Atau tuliskan alasan penolakan..."
                                          class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 focus:outline-none">{{ old('catatan') }}</textarea>
                                <p id="error-catatan-tolak" class="mt-1.5 hidden text-xs font-semibold text-rose-600">
                                    Alasan penolakan wajib diisi terlebih dahulu sebelum menekan Tolak Kunjungan.
                                </p>
                            </div>

                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <button type="submit" name="keputusan" value="Disetujui"
                                        class="inline-flex min-h-[46px] items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-700">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                                    <span>Setujui Masuk</span>
                                </button>

                                <button type="submit" name="keputusan" value="Ditolak" id="btn-tolak-kunjungan"
                                        class="inline-flex min-h-[46px] items-center justify-center gap-2 rounded-xl bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-rose-700">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                                    <span>Tolak Kunjungan</span>
                                </button>
                            </div>
                        </form>
                    @else
                        <div class="mt-3 rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-700">
                            @if (! $kunjungan->memerlukanVerifikasiOperasional())
                                Tamu ini terdaftar untuk tujuan <strong>{{ $kunjungan->area_tujuan }}</strong> sehingga tidak memerlukan verifikasi di Pos Area Operasional (kecuali dialihkan di panel atas).
                            @elseif ($kunjungan->sudahDiverifikasi())
                                Kunjungan ini sudah diverifikasi dengan status <strong>{{ $kunjungan->status }}</strong> dan tidak dapat diverifikasi ulang.
                            @elseif ($kunjungan->isKedaluwarsa())
                                QR Code sudah <strong>kedaluwarsa</strong> (tanggal kunjungan {{ $kunjungan->tanggal_kunjungan->format('d/m/Y') }}).
                            @elseif ($kunjungan->isBelumBerlaku())
                                QR Code <strong>belum berlaku</strong> karena dijadwalkan untuk tanggal {{ $kunjungan->tanggal_kunjungan->format('d/m/Y') }}.
                            @endif
                        </div>
                    @endif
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

        {{-- Right Column: QR Pass & Check-out --}}
        <div class="space-y-6">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 text-center shadow-2xs">
                <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">QR Code Kunjungan</div>
                <div class="mt-4 inline-flex rounded-2xl border border-slate-200 bg-white p-3">
                    {!! $qrSvg !!}
                </div>
                <div class="mt-3 font-mono text-sm font-bold text-slate-900">{{ $kunjungan->kode_qr }}</div>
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
                                    data-modal-title="Catat Keluar Area Operasional?"
                                    data-modal-message="Tamu {{ $kunjungan->tamu->nama }} akan dicatat keluar dari zona Area Operasional (Tahap 1). Check-out final tetap dilakukan di Pos Main Gate."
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
                    @if ($kunjungan->memerlukanVerifikasiOperasional() && $kunjungan->status === 'Disetujui' && ! $kunjungan->sudahKeluarOperasional())
                        <div class="mt-2 rounded-xl border border-amber-200 bg-amber-50 p-3 text-xs text-amber-800">
                            Perhatian: Tamu belum tercatat keluar dari Pos Area Operasional, namun tetap dapat diselesaikan jika tamu langsung keluar.
                        </div>
                    @else
                        <p class="mt-1 text-xs text-slate-500">
                            Tandai tamu keluar dari kawasan PCJL Site BGP agar status berubah menjadi <strong>Selesai</strong>.
                        </p>
                    @endif
                    <form id="form-checkout-final" action="{{ route('petugas.kunjungan.checkout', $kunjungan) }}" method="POST" class="mt-4">
                        @csrf
                        <button type="button"
                                data-modal-trigger="form-checkout-final"
                                data-modal-title="Konfirmasi Check-out Final?"
                                data-modal-message="Tamu {{ $kunjungan->tamu->nama }} akan ditandai telah meninggalkan kawasan PCJL Site BGP dan status kunjungan berubah menjadi Selesai."
                                data-modal-confirm="Ya, Check-out Selesai"
                                data-modal-tone="dark"
                                class="inline-flex min-h-[42px] w-full items-center justify-center rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white transition hover:bg-slate-800">
                            Check-out Final (Selesai)
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>

    {{-- Modern Confirmation Modal (Zero Native Browser Popups) --}}
    <div id="modal-konfirmasi" class="fixed inset-0 z-50 hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="modal-title">
        <div id="modal-backdrop" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs transition-opacity"></div>
        <div class="relative z-10 w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-xl">
            <div class="flex items-start gap-3.5">
                <div id="modal-icon-wrap" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-teal-50 text-teal-700">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </div>
                <div class="flex-1">
                    <h3 id="modal-title" class="text-base font-bold text-slate-900">Konfirmasi Tindakan</h3>
                    <p id="modal-message" class="mt-1.5 text-sm leading-relaxed text-slate-600"></p>
                </div>
            </div>

            <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                <button type="button" id="modal-cancel"
                        class="inline-flex min-h-[40px] items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">
                    Batal
                </button>
                <button type="button" id="modal-confirm"
                        class="inline-flex min-h-[40px] items-center justify-center rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white transition hover:bg-slate-800">
                    Ya, Lanjutkan
                </button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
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
            const modalTitle = document.getElementById('modal-title');
            const modalMsg = document.getElementById('modal-message');
            const modalConfirm = document.getElementById('modal-confirm');
            const modalCancel = document.getElementById('modal-cancel');
            const modalBackdrop = document.getElementById('modal-backdrop');
            const modalIconWrap = document.getElementById('modal-icon-wrap');

            let activeFormId = null;

            const toneClasses = {
                dark: {
                    btn: 'bg-slate-900 hover:bg-slate-800 text-white',
                    icon: 'bg-slate-100 text-slate-800',
                },
                amber: {
                    btn: 'bg-amber-600 hover:bg-amber-700 text-white',
                    icon: 'bg-amber-50 text-amber-700',
                },
                teal: {
                    btn: 'bg-teal-700 hover:bg-teal-800 text-white',
                    icon: 'bg-teal-50 text-teal-700',
                },
            };

            function openModal(trigger) {
                activeFormId = trigger.getAttribute('data-modal-trigger');
                modalTitle.textContent = trigger.getAttribute('data-modal-title') || 'Konfirmasi';
                modalMsg.textContent = trigger.getAttribute('data-modal-message') || '';
                modalConfirm.textContent = trigger.getAttribute('data-modal-confirm') || 'Ya, Lanjutkan';

                const tone = toneClasses[trigger.getAttribute('data-modal-tone') || 'dark'] || toneClasses.dark;
                modalConfirm.className = 'inline-flex min-h-[40px] items-center justify-center rounded-xl px-4 py-2 text-xs font-semibold transition ' + tone.btn;
                modalIconWrap.className = 'flex h-10 w-10 shrink-0 items-center justify-center rounded-xl ' + tone.icon;

                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }

            function closeModal() {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                activeFormId = null;
            }

            document.querySelectorAll('[data-modal-trigger]').forEach((btn) => {
                btn.addEventListener('click', () => openModal(btn));
            });

            modalConfirm?.addEventListener('click', () => {
                if (activeFormId) {
                    const form = document.getElementById(activeFormId);
                    closeModal();
                    form?.submit();
                }
            });

            modalCancel?.addEventListener('click', closeModal);
            modalBackdrop?.addEventListener('click', closeModal);
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                    closeModal();
                }
            });
        });
    </script>
</x-layouts.panel>
