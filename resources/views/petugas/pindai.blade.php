<x-layouts.panel title="Pindai QR Code Tamu">
    @php
        $isOps = $user->isPetugasAreaOperasional();
    @endphp

    <div class="mx-auto max-w-xl space-y-4">
        {{-- Camera Scanner Card --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-2xs sm:p-6">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Pindai Kamera</h2>
                    <p class="text-xs text-slate-500">
                        {{ $isOps ? 'Verifikasi masuk & keluar Area Operasional' : 'Check-out Final Main Gate' }}
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" id="btn-start-scan"
                            class="inline-flex min-h-[38px] items-center rounded-xl bg-teal-700 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-teal-800">
                        Aktifkan
                    </button>
                    <button type="button" id="btn-stop-scan" disabled
                            class="inline-flex min-h-[38px] items-center rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-600 disabled:opacity-40 hover:bg-slate-50">
                        Stop
                    </button>
                </div>
            </div>

            {{-- Camera Selector --}}
            <div id="camera-select-wrap" class="mt-3 hidden">
                <select id="camera-select" aria-label="Pilih Kamera" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-900"></select>
            </div>

            {{-- Scanner Viewport --}}
            <div class="mt-3.5 overflow-hidden rounded-2xl border border-dashed border-slate-300 bg-slate-900/5">
                <div id="qr-reader" class="w-full min-h-[250px] flex items-center justify-center">
                    <div id="scanner-placeholder" class="p-6 text-center">
                        <svg class="mx-auto h-9 w-9 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0ZM18.75 10.5h.008v.008h-.008V10.5Z" />
                        </svg>
                        <p class="mt-2 text-xs font-medium text-slate-500">Kamera belum aktif</p>
                    </div>
                </div>
            </div>

            {{-- Dynamic Scan Feedback Box --}}
            <div id="scan-feedback" class="mt-3.5 hidden rounded-xl p-3.5 text-sm"></div>
        </div>

        {{-- Manual Token Input --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-2xs sm:p-5">
            <label for="manual-kode-qr" class="block text-xs font-bold text-slate-800">Input Manual Kode QR</label>

            @if (session('scan_error'))
                <div class="mt-2.5 rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2.5 text-xs font-medium text-rose-800">
                    {{ session('scan_error') }}
                </div>
            @endif

            <form id="manual-scan-form" action="{{ route('petugas.pindai.cari') }}" method="POST" class="mt-2.5 flex gap-2">
                @csrf
                <input type="text" id="manual-kode-qr" name="kode_qr" value="{{ old('kode_qr') }}" required
                       placeholder="Masukkan kode QR (PCJL-...)"
                       class="flex-1 rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 font-mono text-sm text-slate-900 placeholder:font-sans placeholder:text-slate-400 focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 focus:outline-none">
                <button type="submit"
                        class="inline-flex min-h-[42px] items-center justify-center rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white transition hover:bg-slate-800">
                    Cari
                </button>
            </form>
        </div>
    </div>

    {{-- Modal Konfirmasi & Notifikasi Scan (Check-out & Pengalihan Area) --}}
    <div id="scan-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4" role="dialog" aria-modal="true">
        <div id="scan-modal-backdrop" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs"></div>
        <div class="relative z-10 w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-xl">
            <div class="flex items-start gap-3.5">
                <div id="scan-modal-icon" class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 id="scan-modal-title" class="text-base font-bold text-slate-900"></h3>
                    <p id="scan-modal-subtitle" class="mt-0.5 text-xs font-medium text-slate-500"></p>
                    <p id="scan-modal-message" class="mt-2 text-sm leading-relaxed text-slate-700"></p>
                </div>
            </div>

            {{-- Optional Note Input for Area Redirect --}}
            <div id="scan-modal-note-wrap" class="mt-4 hidden">
                <label for="scan-modal-note" class="block text-xs font-semibold text-slate-700">Catatan Pengalihan (Opsional)</label>
                <input type="text" id="scan-modal-note" placeholder="Contoh: Diarahkan oleh supervisor ke area operasional"
                       class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-teal-600 focus:outline-none">
            </div>

            <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                <button type="button" id="scan-modal-close"
                        class="inline-flex min-h-[40px] items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                    Tutup
                </button>
                <a id="scan-modal-detail" href="#"
                   class="hidden min-h-[40px] items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                    Lihat Detail
                </a>
                <button type="button" id="scan-modal-confirm"
                        class="hidden min-h-[40px] items-center justify-center rounded-xl bg-teal-700 px-4 py-2 text-xs font-semibold text-white hover:bg-teal-800">
                    Konfirmasi
                </button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const btnStart = document.getElementById('btn-start-scan');
            const btnStop = document.getElementById('btn-stop-scan');
            const cameraWrap = document.getElementById('camera-select-wrap');
            const cameraSelect = document.getElementById('camera-select');
            const placeholder = document.getElementById('scanner-placeholder');
            const feedbackBox = document.getElementById('scan-feedback');
            const manualForm = document.getElementById('manual-scan-form');
            const manualInput = document.getElementById('manual-kode-qr');

            // Modal Elements
            const scanModal = document.getElementById('scan-modal');
            const scanModalBackdrop = document.getElementById('scan-modal-backdrop');
            const scanModalIcon = document.getElementById('scan-modal-icon');
            const scanModalTitle = document.getElementById('scan-modal-title');
            const scanModalSubtitle = document.getElementById('scan-modal-subtitle');
            const scanModalMessage = document.getElementById('scan-modal-message');
            const scanModalNoteWrap = document.getElementById('scan-modal-note-wrap');
            const scanModalNote = document.getElementById('scan-modal-note');
            const scanModalClose = document.getElementById('scan-modal-close');
            const scanModalDetail = document.getElementById('scan-modal-detail');
            const scanModalConfirm = document.getElementById('scan-modal-confirm');

            const lookupUrl = @json(route('petugas.pindai.cari'));
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            let html5QrCode = null;
            let isScanning = false;
            let isProcessingCode = false;
            let pendingAction = null;

            function escapeHtml(text) {
                const div = document.createElement('div');
                div.textContent = text ?? '';
                return div.innerHTML;
            }

            function closeScanModal() {
                scanModal.classList.add('hidden');
                scanModal.classList.remove('flex');
                pendingAction = null;
                isProcessingCode = false;
            }

            function openScanModal({ tone = 'success', title, subtitle = '', message, detailUrl = null, showNote = false, confirmLabel = null, onConfirm = null }) {
                const iconTones = {
                    success: 'bg-emerald-50 text-emerald-600',
                    warning: 'bg-amber-50 text-amber-600',
                    error: 'bg-rose-50 text-rose-600',
                    dark: 'bg-slate-100 text-slate-800',
                };
                const btnTones = {
                    success: 'bg-emerald-600 hover:bg-emerald-700 text-white',
                    warning: 'bg-amber-600 hover:bg-amber-700 text-white',
                    teal: 'bg-teal-700 hover:bg-teal-800 text-white',
                    dark: 'bg-slate-900 hover:bg-slate-800 text-white',
                };

                scanModalIcon.className = 'flex h-11 w-11 shrink-0 items-center justify-center rounded-xl ' + (iconTones[tone] || iconTones.success);
                scanModalTitle.textContent = title;
                scanModalSubtitle.textContent = subtitle;
                scanModalSubtitle.classList.toggle('hidden', !subtitle);
                scanModalMessage.textContent = message;

                scanModalNote.value = '';
                scanModalNoteWrap.classList.toggle('hidden', !showNote);

                if (detailUrl) {
                    scanModalDetail.href = detailUrl;
                    scanModalDetail.classList.remove('hidden');
                    scanModalDetail.classList.add('inline-flex');
                } else {
                    scanModalDetail.classList.add('hidden');
                    scanModalDetail.classList.remove('inline-flex');
                }

                if (confirmLabel && onConfirm) {
                    pendingAction = onConfirm;
                    scanModalConfirm.textContent = confirmLabel;
                    const btnColor = tone === 'warning' ? btnTones.warning : (tone === 'dark' ? btnTones.dark : btnTones.teal);
                    scanModalConfirm.className = 'inline-flex min-h-[40px] items-center justify-center rounded-xl px-4 py-2 text-xs font-semibold transition ' + btnColor;
                    scanModalConfirm.classList.remove('hidden');
                    scanModalClose.textContent = 'Batal';
                } else {
                    pendingAction = null;
                    scanModalConfirm.classList.add('hidden');
                    scanModalClose.textContent = 'Selesai';
                }

                scanModal.classList.remove('hidden');
                scanModal.classList.add('flex');
            }

            scanModalConfirm.addEventListener('click', async () => {
                if (!pendingAction) return;
                const fn = pendingAction;
                const note = scanModalNote.value;
                scanModalConfirm.disabled = true;
                try {
                    await fn(note);
                } finally {
                    scanModalConfirm.disabled = false;
                }
            });
            scanModalClose.addEventListener('click', closeScanModal);
            scanModalBackdrop.addEventListener('click', closeScanModal);
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !scanModal.classList.contains('hidden')) {
                    closeScanModal();
                }
            });

            async function postAction(url, payload = {}) {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify(payload),
                });
                const result = await res.json();
                return { ok: res.ok && result.ok, result };
            }

            async function executeCheckout(url, guestTitle, successTitle) {
                try {
                    const { ok, result } = await postAction(url);
                    if (!ok) {
                        openScanModal({
                            tone: 'error',
                            title: 'Check-out Gagal',
                            subtitle: guestTitle,
                            message: result.pesan || 'Tidak dapat memproses check-out.',
                        });
                        return;
                    }

                    openScanModal({
                        tone: 'success',
                        title: successTitle,
                        subtitle: guestTitle,
                        message: result.pesan,
                        detailUrl: result.detail_url,
                    });
                    showFeedback('success', successTitle, result.pesan, result.detail_url);
                } catch (_) {
                    openScanModal({
                        tone: 'error',
                        title: 'Koneksi Terputus',
                        message: 'Gagal menghubungi server untuk mencatat check-out.',
                    });
                }
            }

            function showFeedback(type, title, message, detailUrl = null, extraAction = null) {
                const styles = {
                    error: 'border border-rose-200 bg-rose-50 text-rose-900',
                    warning: 'border border-amber-200 bg-amber-50 text-amber-900',
                    success: 'border border-emerald-200 bg-emerald-50 text-emerald-900',
                };
                feedbackBox.className = 'mt-4 rounded-xl p-4 text-sm ' + (styles[type] || styles.warning);

                let actionsHtml = '<div class="mt-3 flex flex-wrap gap-2">';
                if (extraAction) {
                    actionsHtml += `<button type="button" id="btn-inline-action" class="inline-flex min-h-[38px] items-center rounded-lg bg-teal-700 px-4 py-2 text-xs font-semibold text-white hover:bg-teal-800">${escapeHtml(extraAction.label)}</button>`;
                }
                if (detailUrl) {
                    actionsHtml += `<a href="${detailUrl}" class="inline-flex min-h-[38px] items-center rounded-lg bg-slate-900 px-3.5 py-2 text-xs font-semibold text-white hover:bg-slate-800">Lihat Detail &rarr;</a>`;
                }
                actionsHtml += '</div>';

                feedbackBox.innerHTML = `
                    <div class="font-bold">${escapeHtml(title)}</div>
                    <p class="mt-1 text-xs leading-relaxed">${escapeHtml(message)}</p>
                    ${(extraAction || detailUrl) ? actionsHtml : ''}
                `;
                feedbackBox.classList.remove('hidden');

                if (extraAction) {
                    document.getElementById('btn-inline-action')?.addEventListener('click', extraAction.onClick);
                }
            }

            async function processQrCode(rawCode, fromCamera = true) {
                const kode = (rawCode || '').trim();
                if (!kode || isProcessingCode) return;
                isProcessingCode = true;

                try {
                    const response = await fetch(lookupUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({ kode_qr: kode }),
                    });

                    const data = await response.json();

                    if (!response.ok || !data.ditemukan) {
                        showFeedback('error', 'QR Code Tidak Dikenal', data.pesan || 'Kode QR tidak terdaftar.');
                        setTimeout(() => { isProcessingCode = false; }, 1600);
                        return;
                    }

                    const actions = data.actions || {};
                    const k = data.kunjungan;
                    const guestSubtitle = `${k.tamu.nama} · ${k.tamu.instansi} (${k.area_tujuan})`;
                    const title = `${k.tamu.nama} · ${k.tamu.instansi} (${k.area_tujuan} · ${k.status})`;

                    // Untuk Petugas Operasional saat QR valid (menunggu verifikasi masuk)
                    if (actions.bisa_verifikasi) {
                        if (fromCamera) await stopCamera();
                        window.location.href = data.detail_url;
                        return;
                    }

                    // Pengalihan Tujuan Office/Camp -> Area Operasional
                    if (actions.bisa_alihkan_operasional) {
                        if (fromCamera) await stopCamera();
                        const openRedirectModal = () => openScanModal({
                            tone: 'warning',
                            title: 'Alihkan ke Area Operasional?',
                            subtitle: guestSubtitle,
                            message: data.pesan,
                            detailUrl: data.detail_url,
                            showNote: true,
                            confirmLabel: 'Alihkan & Lanjut Verifikasi',
                            onConfirm: async (catatan) => {
                                const { ok, result } = await postAction(actions.alihkan_operasional_url, { catatan_pengalihan: catatan });
                                if (ok && result.detail_url) {
                                    window.location.href = result.detail_url;
                                } else {
                                    openScanModal({ tone: 'error', title: 'Gagal Mengalihkan', message: result.pesan || 'Terjadi kesalahan.' });
                                }
                            },
                        });
                        showFeedback('warning', title, data.pesan, data.detail_url, {
                            label: 'Alihkan ke Area Operasional',
                            onClick: openRedirectModal,
                        });
                        openRedirectModal();
                        return;
                    }

                    // Check-out Tahap 1 (Pos Area Operasional)
                    if (actions.bisa_checkout_operasional) {
                        if (fromCamera) await stopCamera();
                        const openOpsCheckoutModal = () => openScanModal({
                            tone: 'warning',
                            title: 'Catat Keluar Area Operasional?',
                            subtitle: guestSubtitle,
                            message: data.pesan,
                            detailUrl: data.detail_url,
                            confirmLabel: 'Ya, Catat Keluar',
                            onConfirm: async () => {
                                await executeCheckout(actions.checkout_operasional_url, guestSubtitle, 'Keluar Area Operasional Tercatat');
                            },
                        });
                        showFeedback('success', title, data.pesan, data.detail_url, {
                            label: 'Catat Keluar Area Operasional',
                            onClick: openOpsCheckoutModal,
                        });
                        openOpsCheckoutModal();
                        return;
                    }

                    // Check-out Final (Pos Main Gate)
                    if (actions.bisa_checkout_final) {
                        if (fromCamera) await stopCamera();
                        const fbType = data.kondisi === 'siap_checkout_final_belum_ops' ? 'warning' : 'dark';
                        const openFinalCheckoutModal = () => openScanModal({
                            tone: fbType,
                            title: 'Konfirmasi Check-out Final?',
                            subtitle: guestSubtitle,
                            message: data.pesan,
                            detailUrl: data.detail_url,
                            confirmLabel: 'Ya, Check-out Selesai',
                            onConfirm: async () => {
                                await executeCheckout(actions.checkout_final_url, guestSubtitle, 'Check-out Final Berhasil');
                            },
                        });
                        showFeedback(fbType === 'warning' ? 'warning' : 'success', title, data.pesan, data.detail_url, {
                            label: 'Check-out Final (Selesai)',
                            onClick: openFinalCheckoutModal,
                        });
                        openFinalCheckoutModal();
                        return;
                    }

                    if (fromCamera) await stopCamera();
                    showFeedback('warning', title, data.pesan, data.detail_url);
                    isProcessingCode = false;
                } catch (err) {
                    showFeedback('error', 'Gagal Memproses QR', 'Terjadi gangguan koneksi saat memeriksa kode QR.');
                    setTimeout(() => { isProcessingCode = false; }, 1600);
                }
            }

            manualForm?.addEventListener('submit', function (e) {
                if (manualInput.value.trim()) {
                    e.preventDefault();
                    processQrCode(manualInput.value, false);
                }
            });

            async function startCamera(cameraId = null) {
                if (!window.Html5Qrcode) {
                    showFeedback('error', 'Pustaka Pemindai Tidak Tersedia', 'Pastikan aset Vite sudah dibangun (npm run build).');
                    return;
                }

                try {
                    if (!html5QrCode) {
                        html5QrCode = new window.Html5Qrcode('qr-reader');
                    }

                    const cameras = await window.Html5Qrcode.getCameras();
                    if (!cameras || cameras.length === 0) {
                        showFeedback('error', 'Kamera Tidak Ditemukan', 'Perangkat tidak memiliki kamera aktif atau izin kamera ditolak.');
                        return;
                    }

                    if (cameras.length > 1) {
                        cameraSelect.innerHTML = '';
                        cameras.forEach((cam, idx) => {
                            const opt = document.createElement('option');
                            opt.value = cam.id;
                            opt.textContent = cam.label || `Kamera ${idx + 1}`;
                            cameraSelect.appendChild(opt);
                        });
                        cameraWrap.classList.remove('hidden');
                    }

                    const preferredCamera = cameraId
                        || cameras.find(c => /back|rear|environment/i.test(c.label))?.id
                        || cameras[0].id;

                    if (cameraSelect.options.length > 0) {
                        cameraSelect.value = preferredCamera;
                    }

                    placeholder?.classList.add('hidden');
                    feedbackBox.classList.add('hidden');
                    isProcessingCode = false;

                    await html5QrCode.start(
                        preferredCamera,
                        { fps: 10, qrbox: { width: 220, height: 220 } },
                        (decodedText) => processQrCode(decodedText, true),
                        () => {}
                    );

                    isScanning = true;
                    btnStart.disabled = true;
                    btnStop.disabled = false;
                } catch (err) {
                    placeholder?.classList.remove('hidden');
                    showFeedback('error', 'Akses Kamera Gagal', 'Pastikan izin kamera diberikan dan halaman dibuka lewat HTTPS atau localhost.');
                }
            }

            async function stopCamera() {
                if (html5QrCode && isScanning) {
                    try {
                        await html5QrCode.stop();
                    } catch (_) {}
                }
                isScanning = false;
                btnStart.disabled = false;
                btnStop.disabled = true;
            }

            btnStart.addEventListener('click', () => startCamera());
            btnStop.addEventListener('click', () => stopCamera());
            cameraSelect.addEventListener('change', async () => {
                if (isScanning) {
                    await stopCamera();
                    await startCamera(cameraSelect.value);
                }
            });
        });
    </script>
</x-layouts.panel>
