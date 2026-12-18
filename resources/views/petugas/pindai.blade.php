<x-layouts.panel title="Pindai QR Code Tamu">
    @php
        $isOps = $user->isPetugasAreaOperasional();
    @endphp

    <div class="mx-auto max-w-2xl space-y-4 sm:space-y-5">
        <section class="relative overflow-hidden rounded-3xl bg-slate-950 px-4 py-4 text-white shadow-xl shadow-slate-950/15 sm:px-7 sm:py-6">
            <div class="absolute -right-10 -top-10 h-36 w-36 rounded-full bg-amber-400/20 blur-3xl"></div>
            <div class="relative flex items-start gap-3.5 sm:gap-4">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-amber-400 text-slate-950 shadow-lg shadow-black/20 sm:h-12 sm:w-12">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z" /></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[11px] font-bold uppercase tracking-[.16em] text-amber-300 sm:text-xs">Pemeriksaan akses</p>
                    <h2 class="mt-0.5 text-base font-bold sm:mt-1 sm:text-lg">Verifikasi dengan QR Code</h2>
                    <p class="mt-1 text-xs leading-relaxed text-slate-300 sm:text-sm">{{ $isOps ? 'Pastikan identitas fisik tamu cocok sebelum memutuskan akses Area Operasional.' : 'Pindai Visitor Pass untuk mencatat check-out akhir tamu di Main Gate.' }}</p>
                </div>
            </div>
        </section>

        {{-- Camera Scanner Card --}}
        <div class="rounded-3xl border border-slate-200 bg-white p-4 shadow-xl shadow-slate-950/[.06] sm:p-6">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <div class="flex items-center gap-2">
                        <p class="text-xs font-bold uppercase tracking-wider text-red-700">Kamera perangkat</p>
                        <span id="scan-status-pill" class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-600">
                            <span id="scan-status-dot" class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                            <span id="scan-status-text">Nonaktif</span>
                        </span>
                    </div>
                    <h2 class="mt-0.5 text-base font-bold text-slate-900">Pindai QR dengan kamera</h2>
                    <p class="mt-0.5 text-xs text-slate-500">
                        {{ $isOps ? 'Verifikasi masuk & keluar Area Operasional' : 'Check-out Final Main Gate' }}
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" id="btn-start-scan"
                            class="inline-flex min-h-[42px] flex-1 items-center justify-center gap-1.5 rounded-xl bg-red-700 px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-red-800 active:scale-[.98] sm:flex-none">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0Z" /></svg>
                        <span>Aktifkan</span>
                    </button>
                    <button type="button" id="btn-stop-scan" disabled
                            class="inline-flex min-h-[42px] items-center justify-center rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-50 disabled:opacity-40">
                        Stop
                    </button>
                    <button type="button" id="btn-toggle-torch" class="hidden min-h-[42px] items-center justify-center gap-1 rounded-xl border border-amber-200 bg-amber-50 px-3 py-2 text-xs font-semibold text-amber-800 transition hover:bg-amber-100" title="Nyalakan senter">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m3.75 13.5 10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75Z" /></svg>
                        <span id="torch-label">Senter</span>
                    </button>
                    <button type="button" id="btn-toggle-sound" aria-pressed="true"
                            class="inline-flex min-h-[42px] items-center justify-center rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-50"
                            title="Suara notifikasi scan">
                        <svg id="sound-on-icon" class="h-4 w-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.114 5.636a9 9 0 0 1 0 12.728M16.463 8.288a5.25 5.25 0 0 1 0 7.424M6.75 8.25l4.72-4.72a.75.75 0 0 1 1.28.53v15.88a.75.75 0 0 1-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.009 9.009 0 0 1 2.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75Z" /></svg>
                        <svg id="sound-off-icon" class="hidden h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M17.25 9.75 19.5 12m0 0 2.25 2.25M19.5 12l2.25-2.25M19.5 12l-2.25 2.25m-10.5-6 4.72-4.72a.75.75 0 0 1 1.28.53v15.88a.75.75 0 0 1-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.009 9.009 0 0 1 2.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75Z" /></svg>
                    </button>
                </div>
            </div>

            {{-- Camera Selector --}}
            <div id="camera-select-wrap" class="mt-3 hidden">
                <select id="camera-select" aria-label="Pilih Kamera" class="block w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-base text-slate-900 sm:text-xs"></select>
            </div>

            {{-- Scanner Viewport --}}
            <div class="relative mt-4 overflow-hidden rounded-2xl border border-dashed border-slate-300 bg-stone-950/5 p-1.5 sm:p-2">
                <div id="qr-reader" class="w-full min-h-[240px] sm:min-h-[260px] flex items-center justify-center overflow-hidden rounded-xl">
                    <div id="scanner-placeholder" class="p-6 text-center">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-white text-slate-400 shadow-xs">
                            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0ZM18.75 10.5h.008v.008h-.008V10.5Z" />
                            </svg>
                        </div>
                        <p class="mt-3 text-xs font-semibold text-slate-600">Kamera belum aktif</p>
                        <p class="mt-0.5 text-[11px] text-slate-400">Ketuk tombol Aktifkan untuk mulai memindai QR Code tamu.</p>
                    </div>
                </div>
                {{-- Subtle Corner Frame Overlay when active --}}
                <div id="scanner-frame" class="pointer-events-none absolute inset-4 hidden rounded-xl">
                    <span class="absolute left-0 top-0 h-6 w-6 rounded-tl-lg border-l-[3px] border-t-[3px] border-amber-400"></span>
                    <span class="absolute right-0 top-0 h-6 w-6 rounded-tr-lg border-r-[3px] border-t-[3px] border-amber-400"></span>
                    <span class="absolute bottom-0 left-0 h-6 w-6 rounded-bl-lg border-b-[3px] border-l-[3px] border-amber-400"></span>
                    <span class="absolute bottom-0 right-0 h-6 w-6 rounded-br-lg border-b-[3px] border-r-[3px] border-amber-400"></span>
                </div>
            </div>

            {{-- Dynamic Scan Feedback Box --}}
            <div id="scan-feedback" class="mt-3.5 hidden rounded-xl p-3.5 text-sm"></div>
        </div>

        {{-- Manual Token Input --}}
        <div class="rounded-3xl border border-slate-200 bg-white p-4 shadow-xl shadow-slate-950/[.05] sm:p-5">
            <div class="flex items-center gap-3">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-orange-50 text-orange-700">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 9.776c.112-.017.227-.026.344-.026h15.812c.117 0 .232.009.344.026m-16.5 0a2.25 2.25 0 0 0-1.883 2.542l.857 6a2.25 2.25 0 0 0 2.227 1.932H19.05a2.25 2.25 0 0 0 2.227-1.932l.857-6a2.25 2.25 0 0 0-1.883-2.542m-16.5 0V6A2.25 2.25 0 0 1 6 3.75h3.879a1.5 1.5 0 0 1 1.06.44l2.122 2.12a1.5 1.5 0 0 0 1.06.44H18A2.25 2.25 0 0 1 20.25 9v.776" /></svg>
                </span>
                <div><label for="manual-kode-qr" class="block text-sm font-bold text-slate-800">Input kode secara manual</label><p class="text-xs text-slate-500">Gunakan bila kamera tidak tersedia.</p></div>
            </div>

            @if (session('scan_error'))
                <div class="mt-2.5 rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2.5 text-xs font-medium text-rose-800">
                    {{ session('scan_error') }}
                </div>
            @endif

            <form id="manual-scan-form" action="{{ route('petugas.pindai.cari') }}" method="POST" class="mt-3 flex flex-col gap-2 sm:flex-row">
                @csrf
                <input type="text" id="manual-kode-qr" name="kode_qr" value="{{ old('kode_qr') }}" required
                       placeholder="Masukkan kode QR (PCJL-...)"
                       class="min-h-[44px] flex-1 rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 font-mono text-base uppercase text-slate-900 placeholder:font-sans placeholder:normal-case placeholder:text-slate-400 focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 focus:outline-none sm:text-sm">
                <button type="submit"
                        class="inline-flex min-h-[44px] items-center justify-center rounded-xl bg-slate-900 px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-slate-800">
                    Cari Kode
                </button>
            </form>
        </div>
    </div>

    @push('modals')
    {{-- Modal Konfirmasi & Notifikasi Scan (Check-out & Pengalihan Area) --}}
    <div id="scan-modal" class="fixed inset-0 z-[70] hidden items-center justify-center overflow-y-auto p-4 sm:p-6" role="dialog" aria-modal="true" aria-labelledby="scan-modal-title">
        <div id="scan-modal-backdrop" class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm transition-opacity"></div>
        <div class="modal-panel relative z-10 my-auto flex max-h-[calc(100dvh-3rem)] sm:max-h-[calc(100dvh-4rem)] w-full max-w-lg flex-col overflow-hidden rounded-3xl border border-white/80 bg-white shadow-2xl shadow-slate-950/25">
            {{-- Executive Dark Header --}}
            <div id="scan-modal-header" class="shrink-0 bg-slate-950 px-5 py-4 text-white sm:px-6 sm:py-5">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex items-start gap-3.5 min-w-0">
                        <div id="scan-modal-icon" class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-400/15 text-amber-300 ring-1 ring-inset ring-amber-400/25">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p id="scan-modal-eyebrow" class="text-[11px] font-bold uppercase tracking-[0.15em] text-amber-300"></p>
                            <h3 id="scan-modal-title" class="mt-0.5 text-lg font-bold tracking-tight text-white"></h3>
                            <p id="scan-modal-subtitle" class="mt-0.5 truncate text-xs font-medium uppercase text-slate-300"></p>
                        </div>
                    </div>
                    <button type="button" id="scan-modal-x"
                            class="rounded-xl p-2 text-slate-300 transition hover:bg-white/10 hover:text-white"
                            aria-label="Tutup dialog">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Modal Body --}}
            <div class="flex-1 space-y-4 overflow-y-auto p-5 sm:p-6">
                <div id="scan-modal-summary" class="hidden"></div>

                <div id="scan-modal-callout" class="hidden rounded-2xl border px-4 py-3 text-xs leading-relaxed"></div>

                <p id="scan-modal-message" class="text-sm leading-relaxed text-slate-600"></p>

                {{-- Optional Note Input for Area Redirect --}}
                <div id="scan-modal-note-wrap" class="hidden">
                    <label for="scan-modal-note" class="block text-xs font-semibold text-slate-700">Catatan Pengalihan (Opsional)</label>
                    <input type="text" id="scan-modal-note" placeholder="Contoh: Diarahkan oleh supervisor ke area operasional"
                           class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-base text-slate-900 placeholder:text-slate-400 focus:border-teal-600 focus:outline-none sm:text-sm">
                </div>
            </div>

            {{-- Modal Footer --}}
            <div class="shrink-0 flex flex-col-reverse gap-2.5 border-t border-slate-100 bg-slate-50/80 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <a id="scan-modal-detail" href="#"
                   class="hidden min-h-[42px] items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-100">
                    Lihat Detail
                </a>
                <div class="flex flex-col-reverse gap-2 sm:ml-auto sm:flex-row">
                    <button type="button" id="scan-modal-close"
                            class="inline-flex min-h-[42px] items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-100">
                        Batal
                    </button>
                    <button type="button" id="scan-modal-confirm"
                            class="hidden min-h-[42px] items-center justify-center gap-2 rounded-xl bg-slate-900 px-5 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-slate-800 disabled:opacity-60">
                        Konfirmasi
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal keputusan langsung setelah QR Area Operasional berhasil dipindai --}}
    <div id="scan-verification-modal" class="fixed inset-0 z-[70] hidden items-center justify-center overflow-y-auto p-4 sm:p-6" role="dialog" aria-modal="true" aria-labelledby="scan-verification-title">
        <div id="scan-verification-backdrop" class="fixed inset-0 bg-slate-950/55 backdrop-blur-sm"></div>
        <div class="modal-panel relative z-10 my-auto flex max-h-[calc(100dvh-3rem)] sm:max-h-[calc(100dvh-4rem)] w-full max-w-lg flex-col overflow-hidden rounded-3xl border border-white/80 bg-white shadow-2xl shadow-slate-950/25">
            <div class="shrink-0 bg-slate-950 px-5 py-5 text-white sm:px-6">
                <div class="flex items-start justify-between gap-4"><div><p class="text-xs font-bold uppercase tracking-[.15em] text-amber-300">QR valid · keputusan akses</p><h3 id="scan-verification-title" class="mt-1 text-lg font-bold">Verifikasi Area Operasional</h3><p id="scan-verification-guest" class="mt-1 text-sm uppercase text-slate-300"></p></div><button type="button" id="scan-verification-close" class="rounded-xl p-2 text-slate-300 transition hover:bg-white/10 hover:text-white" aria-label="Tutup dialog"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="m6 6 12 12M18 6 6 18" /></svg></button></div>
            </div>
            <form id="scan-verification-form" class="flex min-h-0 flex-1 flex-col">
                <div class="flex-1 overflow-y-auto p-5 sm:p-6">
                    <div id="scan-verification-summary" class="rounded-2xl border border-slate-200 bg-stone-50 p-3.5"></div>
                    <div class="mt-4"><label for="scan-verification-note" class="block text-sm font-semibold text-slate-800">Catatan / alasan</label><p class="mt-0.5 text-xs text-slate-500">Wajib diisi jika kunjungan ditolak.</p><textarea id="scan-verification-note" rows="3" placeholder="Contoh: Identitas sesuai dan APD lengkap..." class="mt-2 block w-full rounded-2xl border border-slate-300 bg-white px-3.5 py-2.5 text-base text-slate-900 placeholder:text-slate-400 focus:border-red-700 focus:ring-2 focus:ring-red-700/20 focus:outline-none sm:text-sm"></textarea><p id="scan-verification-error" class="mt-1.5 hidden text-xs font-semibold text-rose-600">Alasan penolakan wajib diisi terlebih dahulu.</p></div>
                </div>
                <div class="shrink-0 grid grid-cols-1 gap-2.5 border-t border-slate-100 bg-slate-50/80 px-5 py-4 sm:grid-cols-2 sm:px-6"><button type="button" id="scan-approve" class="inline-flex min-h-[46px] items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-700"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>Setujui Masuk</button><button type="button" id="scan-reject" class="inline-flex min-h-[46px] items-center justify-center gap-2 rounded-xl bg-rose-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-rose-700"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>Tolak Kunjungan</button></div>
            </form>
        </div>
    </div>
    @endpush

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const btnStart = document.getElementById('btn-start-scan');
            const btnStop = document.getElementById('btn-stop-scan');
            const btnTorch = document.getElementById('btn-toggle-torch');
            const torchLabel = document.getElementById('torch-label');
            const btnSound = document.getElementById('btn-toggle-sound');
            const soundOnIcon = document.getElementById('sound-on-icon');
            const soundOffIcon = document.getElementById('sound-off-icon');
            const statusPill = document.getElementById('scan-status-pill');
            const statusDot = document.getElementById('scan-status-dot');
            const statusText = document.getElementById('scan-status-text');
            const scannerFrame = document.getElementById('scanner-frame');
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
            const scanModalEyebrow = document.getElementById('scan-modal-eyebrow');
            const scanModalTitle = document.getElementById('scan-modal-title');
            const scanModalSubtitle = document.getElementById('scan-modal-subtitle');
            const scanModalCallout = document.getElementById('scan-modal-callout');
            const scanModalMessage = document.getElementById('scan-modal-message');
            const scanModalSummary = document.getElementById('scan-modal-summary');
            const scanModalNoteWrap = document.getElementById('scan-modal-note-wrap');
            const scanModalNote = document.getElementById('scan-modal-note');
            const scanModalX = document.getElementById('scan-modal-x');
            const scanModalClose = document.getElementById('scan-modal-close');
            const scanModalDetail = document.getElementById('scan-modal-detail');
            const scanModalConfirm = document.getElementById('scan-modal-confirm');

            const verificationModal = document.getElementById('scan-verification-modal');
            const verificationBackdrop = document.getElementById('scan-verification-backdrop');
            const verificationClose = document.getElementById('scan-verification-close');
            const verificationGuest = document.getElementById('scan-verification-guest');
            const verificationSummary = document.getElementById('scan-verification-summary');
            const verificationNote = document.getElementById('scan-verification-note');
            const verificationError = document.getElementById('scan-verification-error');
            const verificationApprove = document.getElementById('scan-approve');
            const verificationReject = document.getElementById('scan-reject');

            const lookupUrl = @json(route('petugas.pindai.cari'));
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            let html5QrCode = null;
            let isScanning = false;
            let isProcessingCode = false;
            let pendingAction = null;
            let verificationUrl = null;
            let soundEnabled = true;
            let torchOn = false;

            function playScanTone(success = true) {
                if (navigator.vibrate) navigator.vibrate(success ? 70 : [50, 40, 50]);
                if (!soundEnabled) return;
                try {
                    const AudioCtx = window.AudioContext || window.webkitAudioContext;
                    if (!AudioCtx) return;
                    const ctx = new AudioCtx();
                    const osc = ctx.createOscillator();
                    const gain = ctx.createGain();
                    osc.type = 'sine';
                    osc.frequency.value = success ? 880 : 320;
                    gain.gain.setValueAtTime(0.08, ctx.currentTime);
                    gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.14);
                    osc.connect(gain);
                    gain.connect(ctx.destination);
                    osc.start();
                    osc.stop(ctx.currentTime + 0.15);
                } catch (_) {}
            }

            function setScannerUiState(active) {
                if (statusPill && statusDot && statusText) {
                    statusPill.className = active
                        ? 'inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold text-emerald-700'
                        : 'inline-flex items-center gap-1 rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-600';
                    statusDot.className = active ? 'h-1.5 w-1.5 animate-pulse rounded-full bg-emerald-500' : 'h-1.5 w-1.5 rounded-full bg-slate-400';
                    statusText.textContent = active ? 'Aktif' : 'Nonaktif';
                }
                scannerFrame?.classList.toggle('hidden', !active);
            }

            btnSound?.addEventListener('click', () => {
                soundEnabled = !soundEnabled;
                btnSound.setAttribute('aria-pressed', String(soundEnabled));
                soundOnIcon?.classList.toggle('hidden', !soundEnabled);
                soundOffIcon?.classList.toggle('hidden', soundEnabled);
            });

            function escapeHtml(text) {
                const div = document.createElement('div');
                div.textContent = text ?? '';
                return div.innerHTML;
            }

            function toUpper(text) {
                return String(text ?? '').toUpperCase();
            }

            function closeScanModal() {
                scanModal.classList.add('hidden');
                scanModal.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
                pendingAction = null;
                isProcessingCode = false;
            }

            function closeVerificationModal() {
                verificationModal.classList.add('hidden');
                verificationModal.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
                verificationUrl = null;
                verificationNote.value = '';
                verificationError.classList.add('hidden');
                isProcessingCode = false;
            }

            function openVerificationModal(k, url) {
                verificationUrl = url;
                verificationGuest.textContent = `${toUpper(k.tamu.nama)} · ${toUpper(k.kode_qr)}`;
                verificationSummary.innerHTML = `<div class="flex items-center justify-between gap-3"><div class="min-w-0"><p class="truncate text-sm font-bold text-slate-900">${escapeHtml(toUpper(k.tamu.nama))}</p><p class="truncate text-xs text-slate-500">${escapeHtml(toUpper(k.tamu.instansi))}</p></div><span class="rounded-full bg-amber-100 px-2.5 py-1 text-[11px] font-bold text-amber-900">${escapeHtml(k.area_tujuan)}</span></div><p class="mt-3 border-t border-slate-200 pt-3 text-xs leading-relaxed text-slate-600"><span class="font-bold text-slate-800">Identitas:</span> ${escapeHtml(toUpper(k.tamu.nomor_identitas))} &nbsp;·&nbsp; ${escapeHtml(toUpper(k.pihak_dituju))}</p><p class="mt-1.5 text-xs leading-relaxed text-slate-600"><span class="font-bold text-slate-800">Tujuan:</span> ${escapeHtml(toUpper(k.tujuan))}</p>`;
                verificationModal.classList.remove('hidden');
                verificationModal.classList.add('flex');
                document.body.classList.add('overflow-hidden');
                setTimeout(() => verificationNote.focus(), 80);
            }

            async function submitVerification(keputusan) {
                if (!verificationUrl) return;
                const catatan = verificationNote.value.trim();
                if (keputusan === 'Ditolak' && !catatan) {
                    verificationError.classList.remove('hidden');
                    verificationNote.focus();
                    return;
                }
                verificationError.classList.add('hidden');
                verificationApprove.disabled = true;
                verificationReject.disabled = true;
                try {
                    const { ok, result } = await postAction(verificationUrl, { keputusan, catatan });
                    closeVerificationModal();
                    openScanModal({ tone: ok ? 'success' : 'error', title: ok ? 'Verifikasi Tersimpan' : 'Verifikasi Gagal', message: result.pesan || 'Terjadi kesalahan saat menyimpan keputusan.', detailUrl: ok ? result.detail_url : null });
                    showFeedback(ok ? 'success' : 'error', ok ? 'Verifikasi Tersimpan' : 'Verifikasi Gagal', result.pesan || 'Terjadi kesalahan.', ok ? result.detail_url : null, null, true);
                } catch (_) {
                    verificationError.textContent = 'Gagal menghubungi server. Coba kembali.';
                    verificationError.classList.remove('hidden');
                } finally {
                    verificationApprove.disabled = false;
                    verificationReject.disabled = false;
                }
            }

            verificationClose?.addEventListener('click', closeVerificationModal);
            verificationBackdrop?.addEventListener('click', closeVerificationModal);
            verificationApprove?.addEventListener('click', () => submitVerification('Disetujui'));
            verificationReject?.addEventListener('click', () => submitVerification('Ditolak'));
            verificationNote?.addEventListener('input', () => verificationError.classList.add('hidden'));

            function openScanModal({ tone = 'success', eyebrow = 'Konfirmasi Sistem', title, subtitle = '', message = '', summary = null, callout = null, detailUrl = null, showNote = false, confirmLabel = null, onConfirm = null }) {
                const iconTones = {
                    success: 'bg-emerald-400/15 text-emerald-300 ring-emerald-400/25',
                    warning: 'bg-amber-400/15 text-amber-300 ring-amber-400/25',
                    error: 'bg-rose-400/15 text-rose-300 ring-rose-400/25',
                    dark: 'bg-emerald-400/15 text-emerald-300 ring-emerald-400/25',
                };
                const eyebrowTones = {
                    success: 'text-emerald-300',
                    warning: 'text-amber-300',
                    error: 'text-rose-300',
                    dark: 'text-emerald-300',
                };
                const btnTones = {
                    success: 'bg-emerald-600 hover:bg-emerald-700 text-white',
                    warning: 'bg-amber-600 hover:bg-amber-700 text-white',
                    teal: 'bg-teal-700 hover:bg-teal-800 text-white',
                    dark: 'bg-slate-900 hover:bg-slate-800 text-white',
                };
                const calloutTones = {
                    warning: 'border-amber-200 bg-amber-50 text-amber-900',
                    info: 'border-slate-200 bg-slate-50 text-slate-700',
                    error: 'border-rose-200 bg-rose-50 text-rose-900',
                };

                scanModalIcon.className = 'mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl ring-1 ring-inset ' + (iconTones[tone] || iconTones.success);
                scanModalEyebrow.className = 'text-[11px] font-bold uppercase tracking-[0.15em] ' + (eyebrowTones[tone] || eyebrowTones.success);
                scanModalEyebrow.textContent = eyebrow;
                scanModalTitle.textContent = title;
                scanModalSubtitle.textContent = subtitle;
                scanModalSubtitle.classList.toggle('hidden', !subtitle);

                if (message) {
                    scanModalMessage.textContent = message;
                    scanModalMessage.classList.remove('hidden');
                } else {
                    scanModalMessage.textContent = '';
                    scanModalMessage.classList.add('hidden');
                }

                scanModalSummary.innerHTML = summary || '';
                scanModalSummary.classList.toggle('hidden', !summary);

                if (callout && callout.text) {
                    scanModalCallout.className = 'rounded-2xl border px-4 py-3 text-xs leading-relaxed ' + (calloutTones[callout.type || 'info'] || calloutTones.info);
                    scanModalCallout.textContent = callout.text;
                    scanModalCallout.classList.remove('hidden');
                } else {
                    scanModalCallout.classList.add('hidden');
                }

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
                    scanModalConfirm.className = 'inline-flex min-h-[42px] items-center justify-center gap-2 rounded-xl px-5 py-2 text-xs font-bold shadow-sm transition disabled:opacity-60 ' + btnColor;
                    scanModalConfirm.classList.remove('hidden');
                    scanModalConfirm.classList.add('inline-flex');
                    scanModalClose.textContent = 'Batal';
                } else {
                    pendingAction = null;
                    scanModalConfirm.classList.add('hidden');
                    scanModalConfirm.classList.remove('inline-flex');
                    scanModalClose.textContent = 'Tutup';
                }

                scanModal.classList.remove('hidden');
                scanModal.classList.add('flex');
                document.body.classList.add('overflow-hidden');
            }

            scanModalConfirm.addEventListener('click', async () => {
                if (!pendingAction) return;
                const fn = pendingAction;
                const note = scanModalNote.value;
                const originalLabel = scanModalConfirm.textContent;
                scanModalConfirm.disabled = true;
                scanModalConfirm.textContent = 'Memproses...';
                try {
                    await fn(note);
                } finally {
                    scanModalConfirm.disabled = false;
                    scanModalConfirm.textContent = originalLabel;
                }
            });
            scanModalX.addEventListener('click', closeScanModal);
            scanModalClose.addEventListener('click', closeScanModal);
            scanModalBackdrop.addEventListener('click', closeScanModal);
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && verificationModal && !verificationModal.classList.contains('hidden')) closeVerificationModal();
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

                    // Setelah tindakan berhasil, tutup dialog konfirmasi. Cukup
                    // tampilkan notifikasi ringkas tanpa tombol lanjutan.
                    closeScanModal();
                    const successMessage = successTitle === 'Keluar Area Operasional Tercatat'
                        ? 'Pencatatan keluar Area Operasional berhasil disimpan.'
                        : 'Check-out final berhasil disimpan.';
                    showFeedback('success', successTitle, successMessage, null, null, true);
                } catch (_) {
                    openScanModal({
                        tone: 'error',
                        title: 'Koneksi Terputus',
                        message: 'Gagal menghubungi server untuk mencatat check-out.',
                    });
                }
            }

            function showFeedback(type, title, message, detailUrl = null, extraAction = null, allowRescan = false) {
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
                if (allowRescan && !isScanning) {
                    actionsHtml += `<button type="button" id="btn-inline-rescan" class="inline-flex min-h-[38px] items-center rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">Pindai Lagi</button>`;
                }
                actionsHtml += '</div>';

                feedbackBox.innerHTML = `
                    <div class="font-bold">${escapeHtml(title)}</div>
                    <p class="mt-1 text-xs leading-relaxed">${escapeHtml(message)}</p>
                    ${(extraAction || detailUrl || (allowRescan && !isScanning)) ? actionsHtml : ''}
                `;
                feedbackBox.classList.remove('hidden');

                if (extraAction) {
                    document.getElementById('btn-inline-action')?.addEventListener('click', extraAction.onClick);
                }
                document.getElementById('btn-inline-rescan')?.addEventListener('click', () => startCamera(cameraSelect?.value || null));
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
                        playScanTone(false);
                        showFeedback('error', 'QR Code Tidak Dikenal', data.pesan || 'Kode QR tidak terdaftar.');
                        setTimeout(() => { isProcessingCode = false; }, 1600);
                        return;
                    }

                    playScanTone(true);

                    const actions = data.actions || {};
                    const k = data.kunjungan;
                    const guestSubtitle = `${toUpper(k.tamu.nama)} · ${toUpper(k.tamu.instansi)}`;
                    const title = `${toUpper(k.tamu.nama)} · ${toUpper(k.tamu.instansi)} (${k.area_tujuan} · ${k.status})`;
                    const areaBadgeClass = k.area_tujuan === 'Area Operasional'
                        ? 'bg-amber-100 text-amber-900'
                        : (k.area_tujuan === 'Camp' ? 'bg-indigo-100 text-indigo-800' : 'bg-teal-100 text-teal-900');
                    const statusBadgeClass = k.status === 'Disetujui'
                        ? 'bg-emerald-100 text-emerald-800'
                        : 'bg-sky-100 text-sky-800';
                    const checkoutInfo = `
                        <div class="rounded-2xl border border-slate-200 bg-stone-50/80 p-4">
                            <div class="flex items-start justify-between gap-3 border-b border-slate-200/80 pb-3">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-bold text-slate-900">${escapeHtml(toUpper(k.tamu.nama))}</p>
                                    <p class="truncate text-xs text-slate-500">${escapeHtml(toUpper(k.tamu.instansi))}</p>
                                </div>
                                <span class="shrink-0 rounded-lg bg-white px-2.5 py-1 font-mono text-[11px] font-bold tracking-wide text-slate-700 ring-1 ring-slate-200">${escapeHtml(toUpper(k.kode_qr))}</span>
                            </div>
                            <div class="mt-3 flex flex-wrap items-center gap-2">
                                <span class="rounded-lg px-2.5 py-1 text-[11px] font-semibold ${areaBadgeClass}">${escapeHtml(k.area_tujuan)}</span>
                                <span class="rounded-lg px-2.5 py-1 text-[11px] font-semibold ${statusBadgeClass}">${escapeHtml(k.status)}</span>
                                ${k.waktu_keluar_operasional ? `<span class="rounded-lg bg-white px-2.5 py-1 text-[11px] font-medium text-slate-600 ring-1 ring-slate-200">Keluar Ops: ${escapeHtml(k.waktu_keluar_operasional)}</span>` : ''}
                            </div>
                            <dl class="mt-3.5 space-y-2 border-t border-slate-200/80 pt-3 text-xs">
                                <div class="flex items-center justify-between gap-4">
                                    <dt class="text-slate-500">Identitas</dt>
                                    <dd class="font-mono font-semibold text-slate-800">${escapeHtml(toUpper(k.tamu.nomor_identitas))}</dd>
                                </div>
                                <div class="flex items-center justify-between gap-4">
                                    <dt class="text-slate-500">Pihak Dituju</dt>
                                    <dd class="text-right font-semibold text-slate-900">${escapeHtml(toUpper(k.pihak_dituju))}</dd>
                                </div>
                                <div class="flex items-start justify-between gap-4">
                                    <dt class="shrink-0 text-slate-500">Tujuan</dt>
                                    <dd class="max-w-[68%] text-right leading-relaxed text-slate-700">${escapeHtml(toUpper(k.tujuan))}</dd>
                                </div>
                            </dl>
                        </div>`;

                    // Untuk Petugas Operasional saat QR valid (menunggu verifikasi masuk)
                    if (actions.bisa_verifikasi) {
                        if (fromCamera) await stopCamera();
                        openVerificationModal(k, actions.verifikasi_url);
                        return;
                    }

                    // Pengalihan Tujuan Office/Camp -> Area Operasional
                    if (actions.bisa_alihkan_operasional) {
                        if (fromCamera) await stopCamera();
                        const openRedirectModal = () => openScanModal({
                            tone: 'warning',
                            eyebrow: 'Pengalihan Tujuan',
                            title: 'Alihkan ke Area Operasional',
                            subtitle: guestSubtitle,
                            summary: checkoutInfo,
                            callout: { type: 'warning', text: data.pesan },
                            detailUrl: data.detail_url,
                            showNote: true,
                            confirmLabel: 'Alihkan & Lanjut Verifikasi',
                            onConfirm: async (catatan) => {
                                const { ok, result } = await postAction(actions.alihkan_operasional_url, { catatan_pengalihan: catatan });
                                if (ok && result.detail_url) {
                                    window.location.href = result.detail_url;
                                } else {
                                    openScanModal({ tone: 'error', eyebrow: 'Gagal', title: 'Gagal Mengalihkan', message: result.pesan || 'Terjadi kesalahan.' });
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
                        const compactOpsMessage = 'Catat tamu telah keluar dari Area Operasional?';
                        const openOpsCheckoutModal = () => openScanModal({
                            tone: 'warning',
                            eyebrow: 'Tahap 1 · Pos Area Operasional',
                            title: 'Catat Keluar Area Operasional',
                            subtitle: `${toUpper(k.tamu.nama)} · ${toUpper(k.kode_qr)}`,
                            summary: checkoutInfo,
                            callout: { type: 'info', text: 'Tamu akan tercatat keluar dari zona operasi. Check-out final tetap dilakukan di Pos Main Gate.' },
                            confirmLabel: 'Ya, Catat Keluar',
                            onConfirm: async () => {
                                await executeCheckout(actions.checkout_operasional_url, guestSubtitle, 'Keluar Area Operasional Tercatat');
                            },
                        });
                        showFeedback('success', 'Konfirmasi Keluar Operasional', compactOpsMessage, null, {
                            label: 'Catat Keluar Area Operasional',
                            onClick: openOpsCheckoutModal,
                        });
                        openOpsCheckoutModal();
                        return;
                    }

                    // Check-out Final (Pos Main Gate)
                    if (actions.bisa_checkout_final) {
                        if (fromCamera) await stopCamera();
                        const belumOps = data.kondisi === 'siap_checkout_final_belum_ops';
                        const fbType = belumOps ? 'warning' : 'dark';
                        const compactMessage = 'Tandai tamu telah keluar dari kawasan?';
                        const calloutConfig = belumOps
                            ? { type: 'warning', text: 'Tamu belum di-scan keluar di Pos Area Operasional. Waktu keluar operasional akan otomatis disamakan dengan jam check-out Main Gate.' }
                            : (k.area_tujuan === 'Area Operasional'
                                ? { type: 'info', text: `Tamu sudah keluar Area Operasional (${k.waktu_keluar_operasional || '-'}). Konfirmasi untuk menyelesaikan kunjungan.` }
                                : { type: 'info', text: 'Status kunjungan akan diperbarui menjadi Selesai.' });

                        const openFinalCheckoutModal = () => openScanModal({
                            tone: fbType,
                            eyebrow: 'Check-out Final · Pos Main Gate',
                            title: 'Selesaikan Kunjungan Tamu',
                            subtitle: `${toUpper(k.tamu.nama)} · ${toUpper(k.kode_qr)}`,
                            summary: checkoutInfo,
                            callout: calloutConfig,
                            confirmLabel: 'Selesaikan Check-out',
                            onConfirm: async () => {
                                await executeCheckout(actions.checkout_final_url, guestSubtitle, 'Check-out Final Berhasil');
                            },
                        });
                        showFeedback(fbType === 'warning' ? 'warning' : 'success', 'Konfirmasi Check-out', compactMessage, null, {
                            label: 'Check-out Final (Selesai)',
                            onClick: openFinalCheckoutModal,
                        });
                        openFinalCheckoutModal();
                        return;
                    }

                    if (fromCamera) await stopCamera();
                    showFeedback('warning', title, data.pesan, data.detail_url, null, true);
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

            manualInput?.addEventListener('input', function () {
                this.value = this.value.toUpperCase();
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
                    setScannerUiState(true);

                    try {
                        const caps = html5QrCode.getRunningTrackCapabilities?.();
                        if (caps && caps.torch) {
                            btnTorch?.classList.remove('hidden');
                            btnTorch?.classList.add('inline-flex');
                        }
                    } catch (_) {}
                } catch (err) {
                    placeholder?.classList.remove('hidden');
                    setScannerUiState(false);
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
                torchOn = false;
                if (torchLabel) torchLabel.textContent = 'Senter';
                btnTorch?.classList.add('hidden');
                btnTorch?.classList.remove('inline-flex');
                btnStart.disabled = false;
                btnStop.disabled = true;
                setScannerUiState(false);
            }

            btnTorch?.addEventListener('click', async () => {
                if (!html5QrCode || !isScanning) return;
                try {
                    torchOn = !torchOn;
                    await html5QrCode.applyVideoConstraints({ advanced: [{ torch: torchOn }] });
                    if (torchLabel) torchLabel.textContent = torchOn ? 'Matikan' : 'Senter';
                } catch (_) {
                    torchOn = false;
                }
            });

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
