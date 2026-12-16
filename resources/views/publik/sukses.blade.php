<x-layouts.publik title="Kartu QR Tamu · {{ $kunjungan->kode_qr }}">
    <div class="mx-auto max-w-lg">
        {{-- Digital Visitor Card --}}
        <div class="print-card overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            {{-- Card Header --}}
            <div class="border-b border-slate-100 bg-slate-900 px-6 py-5 text-white">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <div class="text-[11px] font-semibold uppercase tracking-widest text-teal-300">Visitor Pass · PCJL Site BGP</div>
                        <h1 class="mt-1 text-lg font-bold">{{ $kunjungan->tamu->nama }}</h1>
                        <p class="text-xs text-slate-300">{{ $kunjungan->tamu->instansi }}</p>
                    </div>
                    <x-status-badge :status="$kunjungan->status" :kedaluwarsa="$kunjungan->isKedaluwarsa()" />
                </div>
            </div>

            {{-- QR Code Box --}}
            <div class="flex flex-col items-center border-b border-dashed border-slate-200 bg-white px-6 py-7">
                <div id="qr-svg-container" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-2xs">
                    {!! $qrSvg !!}
                </div>
                <div class="mt-4 text-center">
                    <div class="text-[11px] font-medium uppercase tracking-wider text-slate-400">Kode Kunjungan</div>
                    <div class="mt-0.5 font-mono text-base font-bold tracking-wider text-slate-900">{{ $kunjungan->kode_qr }}</div>
                </div>
                <p class="mt-2 max-w-xs text-center text-xs text-slate-500">
                    Berlaku pada tanggal <strong class="text-slate-700">{{ $kunjungan->tanggal_kunjungan->translatedFormat('d F Y') }}</strong>
                </p>
            </div>

            {{-- Visit Info --}}
            <div class="space-y-3 px-6 py-5 text-sm">
                <div class="flex items-center justify-between gap-4">
                    <span class="text-slate-500">Area Tujuan</span>
                    <x-area-badge :area="$kunjungan->area_tujuan" />
                </div>
                <div class="flex items-start justify-between gap-4">
                    <span class="text-slate-500">Pihak Dituju</span>
                    <span class="text-right font-medium text-slate-900">{{ $kunjungan->pihak_dituju }}</span>
                </div>
                <div class="flex items-start justify-between gap-4">
                    <span class="text-slate-500">Tujuan</span>
                    <span class="max-w-[65%] text-right text-slate-700">{{ $kunjungan->tujuan }}</span>
                </div>
                <div class="flex items-center justify-between gap-4">
                    <span class="text-slate-500">Waktu Daftar</span>
                    <span class="text-slate-700">{{ $kunjungan->waktu_dibuat?->format('d/m/Y H:i') }} WIB</span>
                </div>
            </div>

            {{-- Guidance Banner --}}
            <div class="border-t border-slate-100 bg-slate-50 px-6 py-4">
                @if ($kunjungan->memerlukanVerifikasiOperasional())
                    <div class="flex items-start gap-2.5 text-xs text-amber-800">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-amber-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                        </svg>
                        <span>
                            <strong>Perhatian:</strong> Karena area tujuan Anda adalah <strong>Area Operasional</strong>, tunjukkan QR Code ini bersama identitas asli kepada petugas di Pos Area Operasional untuk verifikasi.
                        </span>
                    </div>
                @else
                    <div class="flex items-start gap-2.5 text-xs text-teal-800">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-teal-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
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
        document.getElementById('btn-download-qr')?.addEventListener('click', function () {
            const svgEl = document.querySelector('#qr-svg-container svg');
            if (!svgEl) return;

            const serializer = new XMLSerializer();
            const svgString = serializer.serializeToString(svgEl);
            const svgBlob = new Blob([svgString], { type: 'image/svg+xml;charset=utf-8' });
            const url = URL.createObjectURL(svgBlob);

            const img = new Image();
            img.onload = function () {
                const padding = 32;
                const labelHeight = 48;
                const canvas = document.createElement('canvas');
                canvas.width = img.width + padding * 2;
                canvas.height = img.height + padding * 2 + labelHeight;

                const ctx = canvas.getContext('2d');
                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, canvas.width, canvas.height);
                ctx.drawImage(img, padding, padding);

                ctx.fillStyle = '#0f172a';
                ctx.font = 'bold 16px monospace';
                ctx.textAlign = 'center';
                ctx.fillText(@json($kunjungan->kode_qr), canvas.width / 2, img.height + padding + 26);

                ctx.fillStyle = '#64748b';
                ctx.font = '12px sans-serif';
                ctx.fillText('PCJL Site BGP · ' + @json($kunjungan->tanggal_kunjungan->format('d/m/Y')), canvas.width / 2, img.height + padding + 46);

                URL.revokeObjectURL(url);

                const link = document.createElement('a');
                link.download = 'QR-Tamu-' + @json($kunjungan->kode_qr) + '.png';
                link.href = canvas.toDataURL('image/png');
                link.click();
            };
            img.src = url;
        });
    </script>
</x-layouts.publik>
