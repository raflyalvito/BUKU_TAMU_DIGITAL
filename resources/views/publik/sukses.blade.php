<x-layouts.publik title="Kartu QR Tamu · {{ $kunjungan->kode_qr }}">
    <div class="mx-auto max-w-lg">
        {{-- Digital Visitor Card --}}
        <div class="print-card overflow-hidden rounded-3xl border border-white/80 bg-white shadow-xl shadow-slate-950/[.12]">
            {{-- Card Header --}}
            <div class="relative overflow-hidden border-b border-white/10 bg-slate-950 px-5 py-5 text-white sm:px-6 sm:py-6">
                <div class="absolute -right-8 -top-12 h-36 w-36 rounded-full bg-amber-400/20 blur-3xl"></div>
                <div class="relative flex flex-wrap items-start justify-between gap-2.5 sm:flex-nowrap sm:items-center sm:gap-3">
                    <div class="flex min-w-0 flex-1 items-start gap-3 sm:items-center">
                        <x-brand-logo size="sm" class="mt-0.5 sm:mt-0 sm:h-10 sm:w-10" />
                        <div class="min-w-0 flex-1">
                            <div class="text-[11px] font-semibold uppercase tracking-widest text-amber-300">Visitor Pass · PetroChina Site BGP</div>
                            <h1 class="mt-0.5 break-words text-base font-bold tracking-wide sm:text-lg">{{ \Illuminate\Support\Str::upper($kunjungan->tamu->nama) }}</h1>
                            <p class="break-words text-xs font-semibold tracking-wider text-slate-300">{{ \Illuminate\Support\Str::upper($kunjungan->tamu->instansi) }}</p>
                        </div>
                    </div>
                    <x-status-badge :status="$kunjungan->status" :kedaluwarsa="$kunjungan->isKedaluwarsa()" class="shrink-0" />
                </div>
            </div>

            {{-- QR Code Box --}}
            <div class="relative flex flex-col items-center border-b border-dashed border-slate-200 bg-white px-5 py-6 sm:px-6 sm:py-7">
                <span aria-hidden="true" class="no-print absolute -bottom-3 -left-3 h-6 w-6 rounded-full border border-slate-200/70 bg-[#f7f7f5]"></span>
                <span aria-hidden="true" class="no-print absolute -bottom-3 -right-3 h-6 w-6 rounded-full border border-slate-200/70 bg-[#f7f7f5]"></span>
                <div id="qr-svg-container" class="rounded-2xl border border-slate-200 bg-white p-3.5 shadow-2xs sm:p-4">
                    {!! $qrSvg !!}
                </div>
                <div class="mt-4 text-center">
                    <div class="text-[11px] font-medium uppercase tracking-wider text-slate-400">Kode Kunjungan</div>
                    <div class="mt-1 flex items-center justify-center gap-2">
                        <span class="font-mono text-base font-bold tracking-wider text-slate-900">{{ $kunjungan->kode_qr }}</span>
                        <button type="button" id="btn-copy-qr"
                                class="no-print inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-slate-50 px-2 py-1 text-[11px] font-semibold text-slate-600 transition hover:bg-slate-100 active:scale-95">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 0 1-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 0 1 1.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 0 0-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 0 1-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 0 0-3.375-3.375h-1.5a1.125 1.125 0 0 1-1.125-1.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H9.75" /></svg>
                            <span id="copy-qr-label">Salin</span>
                        </button>
                    </div>
                </div>
                <p class="mt-2 max-w-xs text-center text-xs text-slate-500">
                    Berlaku pada tanggal <strong class="text-slate-700">{{ $kunjungan->tanggal_kunjungan->translatedFormat('d F Y') }}</strong>
                </p>
            </div>

            {{-- Visit Info --}}
            <div class="space-y-3 px-5 py-5 text-sm sm:px-6">
                <div class="flex items-center justify-between gap-4">
                    <span class="shrink-0 text-slate-500">Area Tujuan</span>
                    <x-area-badge :area="$kunjungan->area_tujuan" />
                </div>
                <div class="flex items-start justify-between gap-4">
                    <span class="shrink-0 text-slate-500">Pihak Dituju</span>
                    <span class="min-w-0 break-words text-right font-bold tracking-wide text-slate-900">{{ \Illuminate\Support\Str::upper($kunjungan->pihak_dituju) }}</span>
                </div>
                <div class="flex items-start justify-between gap-4">
                    <span class="shrink-0 text-slate-500">Tujuan</span>
                    <span class="min-w-0 max-w-[65%] break-words text-right font-medium tracking-wide text-slate-700">{{ \Illuminate\Support\Str::upper($kunjungan->tujuan) }}</span>
                </div>
                <div class="flex items-center justify-between gap-4">
                    <span class="shrink-0 text-slate-500">Waktu Daftar</span>
                    <span class="text-right text-slate-700">{{ $kunjungan->waktu_dibuat?->format('d/m/Y H:i') }} WIB</span>
                </div>
            </div>

            {{-- Guidance Banner --}}
            <div class="border-t border-slate-100 px-5 py-4 sm:px-6 {{ $kunjungan->memerlukanVerifikasiOperasional() ? 'bg-amber-50/70' : 'bg-emerald-50/70' }}">
                @if ($kunjungan->memerlukanVerifikasiOperasional())
                    <div class="flex items-start gap-2.5 text-xs leading-relaxed text-amber-900">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-amber-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                        </svg>
                        <span>
                            <strong>Perhatian:</strong> Karena area tujuan Anda adalah <strong>Area Operasional</strong>, tunjukkan QR Code ini bersama identitas asli kepada petugas di Pos Area Operasional untuk verifikasi.
                        </span>
                    </div>
                @else
                    <div class="flex items-start gap-2.5 text-xs leading-relaxed text-emerald-900">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <span>
                            Kunjungan Anda ke area <strong>{{ $kunjungan->area_tujuan }}</strong> telah terdaftar dan tidak memerlukan verifikasi lanjutan di pos area operasional.
                        </span>
                    </div>
                @endif
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="no-print mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2">
            <button type="button" id="btn-download-qr"
                    class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-xl bg-teal-700 px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-teal-800">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                </svg>
                <span>Simpan Gambar QR</span>
            </button>

            <button type="button" onclick="window.print()"
                    class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-xs transition hover:bg-slate-50">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z" />
                </svg>
                <span>Cetak Visitor Card</span>
            </button>
        </div>

        <div class="no-print mt-4 text-center">
            <a href="{{ route('pendaftaran.create') }}" class="text-xs font-semibold text-teal-700 hover:text-teal-800 hover:underline">
                &larr; Daftarkan Tamu Lain
            </a>
        </div>
    </div>

    <script>
        document.getElementById('btn-copy-qr')?.addEventListener('click', async function () {
            const label = document.getElementById('copy-qr-label');
            const code = @json($kunjungan->kode_qr);
            try {
                await navigator.clipboard.writeText(code);
                if (label) {
                    label.textContent = 'Tersalin!';
                    setTimeout(() => { label.textContent = 'Salin'; }, 1600);
                }
            } catch (_) {}
        });

        document.getElementById('btn-download-qr')?.addEventListener('click', function () {
            const svgEl = document.querySelector('#qr-svg-container svg');
            if (!svgEl) return;

            const serializer = new XMLSerializer();
            const svgString = serializer.serializeToString(svgEl);
            const svgBlob = new Blob([svgString], { type: 'image/svg+xml;charset=utf-8' });
            const url = URL.createObjectURL(svgBlob);

            const drawAndSave = (qrImg, logoImg) => {
                const padding = 32;
                const headerHeight = logoImg ? 52 : 0;
                const labelHeight = 50;
                const canvas = document.createElement('canvas');
                canvas.width = qrImg.width + padding * 2;
                canvas.height = qrImg.height + padding * 2 + headerHeight + labelHeight;

                const ctx = canvas.getContext('2d');
                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, canvas.width, canvas.height);

                if (logoImg) {
                    const logoSize = 30;
                    const labelText = 'PetroChina · Site BGP';
                    ctx.font = 'bold 13px sans-serif';
                    const textWidth = ctx.measureText(labelText).width;
                    const totalWidth = logoSize + 8 + textWidth;
                    const startX = (canvas.width - totalWidth) / 2;
                    ctx.drawImage(logoImg, startX, 20, logoSize, logoSize);
                    ctx.fillStyle = '#0f172a';
                    ctx.textAlign = 'left';
                    ctx.textBaseline = 'middle';
                    ctx.fillText(labelText, startX + logoSize + 8, 20 + logoSize / 2);
                    ctx.textBaseline = 'alphabetic';
                }

                const qrTop = padding + headerHeight;
                ctx.drawImage(qrImg, padding, qrTop);

                ctx.fillStyle = '#0f172a';
                ctx.font = 'bold 16px monospace';
                ctx.textAlign = 'center';
                ctx.fillText(@json($kunjungan->kode_qr), canvas.width / 2, qrImg.height + qrTop + 26);

                ctx.fillStyle = '#64748b';
                ctx.font = '12px sans-serif';
                ctx.fillText('PCJL Site BGP · ' + @json($kunjungan->tanggal_kunjungan->format('d/m/Y')), canvas.width / 2, qrImg.height + qrTop + 46);

                URL.revokeObjectURL(url);

                canvas.toBlob((pngBlob) => {
                    if (!pngBlob) return;

                    const downloadUrl = URL.createObjectURL(pngBlob);
                    const link = document.createElement('a');
                    link.download = 'QR-Tamu-' + @json($kunjungan->kode_qr) + '.png';
                    link.href = downloadUrl;
                    link.style.display = 'none';

                    // Some browsers ignore a programmatic click on a link that
                    // is not attached to the document. Attach it briefly so the
                    // generated PNG is saved consistently on desktop and mobile.
                    document.body.appendChild(link);
                    link.click();
                    link.remove();

                    window.setTimeout(() => URL.revokeObjectURL(downloadUrl), 1000);
                }, 'image/png');
            };

            const img = new Image();
            img.onload = function () {
                const logo = new Image();
                logo.onload = () => drawAndSave(img, logo);
                logo.onerror = () => drawAndSave(img, null);
                logo.src = @json(asset('images/logo-petrochina.png'));
            };
            img.src = url;
        });
    </script>
</x-layouts.publik>
