<x-layouts.panel title="QR Pendaftaran Tamu">
    <div class="no-print mb-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
        <div>
            <p class="text-xs font-bold uppercase tracking-[.14em] text-red-700">Akses mandiri tamu</p>
            <p class="mt-1 max-w-2xl text-xs leading-relaxed text-slate-600 sm:text-sm">
                Cetak QR ini dan letakkan di area penerimaan. Tamu cukup memindai QR untuk langsung membuka formulir pendaftaran tanpa mengetik alamat website.
            </p>
        </div>
        <button type="button" onclick="window.print()"
                class="inline-flex min-h-[42px] items-center justify-center gap-2 rounded-xl bg-teal-700 px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-teal-800">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v3m10.5-3v3M5.25 9.75h13.5M6.75 18.75h10.5M6.75 14.25h10.5M6 21h12a1.5 1.5 0 0 0 1.5-1.5v-12A1.5 1.5 0 0 0 18 6H6a1.5 1.5 0 0 0-1.5 1.5v12A1.5 1.5 0 0 0 6 21Z" /></svg>
            Cetak QR
        </button>
    </div>

    <section class="mx-auto max-w-xl overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-xl shadow-slate-950/[.08]">
        <div class="bg-slate-950 px-7 py-7 text-center text-white sm:px-10">
            <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-white/10 ring-1 ring-white/20">
                <x-brand-logo size="sm" class="h-9 w-9" />
            </div>
            <p class="text-[11px] font-bold uppercase tracking-[.2em] text-amber-300">PetroChina International Jabung Ltd</p>
            <h2 class="mt-2 text-2xl font-extrabold tracking-tight sm:text-3xl">Buku Tamu Digital</h2>
            <p class="mt-2 text-sm text-slate-300">Site BGP</p>
        </div>

        <div class="px-7 py-8 text-center sm:px-10">
            <p class="text-lg font-extrabold text-slate-900">Scan untuk daftar kunjungan</p>
            <p class="mx-auto mt-2 max-w-sm text-sm leading-relaxed text-slate-500">Arahkan kamera ponsel ke QR Code ini. Formulir pendaftaran akan terbuka secara otomatis.</p>

            <div class="mx-auto mt-6 inline-flex rounded-3xl border-[10px] border-white bg-white p-2 shadow-lg ring-1 ring-slate-200">
                <div class="h-64 w-64 sm:h-72 sm:w-72 [&_svg]:h-full [&_svg]:w-full" aria-label="QR Code menuju formulir pendaftaran">
                    {!! $qrSvg !!}
                </div>
            </div>

            <div class="mt-6 rounded-2xl bg-amber-50 px-4 py-3 text-left text-xs leading-relaxed text-amber-900 ring-1 ring-amber-100">
                <span class="font-bold">Petunjuk:</span> Siapkan kartu identitas, isi data dengan benar, lalu simpan QR Code kunjungan yang diterbitkan sistem.
            </div>
            <p class="mt-5 break-all text-[10px] text-slate-400">{{ $urlPendaftaran }}</p>
        </div>
    </section>
</x-layouts.panel>
