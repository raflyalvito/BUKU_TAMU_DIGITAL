<x-layouts.publik title="Pendaftaran Tamu · PCJL Site BGP">
    <div class="mx-auto max-w-3xl">
        {{-- Hero Header --}}
        <div class="relative mb-4 overflow-hidden rounded-3xl bg-slate-950 px-4 py-6 shadow-xl shadow-slate-950/15 sm:mb-6 sm:px-10 sm:py-10">
            <div class="absolute -left-12 -top-16 h-44 w-44 rounded-full bg-amber-400/20 blur-3xl"></div>
            <div class="absolute -bottom-16 -right-8 h-44 w-44 rounded-full bg-red-500/15 blur-3xl"></div>
            <div class="relative">
                <p class="text-[10.5px] font-bold uppercase leading-snug tracking-[.1em] text-amber-300 sm:text-xs sm:tracking-[.14em]">PetroChina International Jabung Ltd · Site BGP</p>
                <span class="mt-2 inline-flex items-center gap-1.5 rounded-full border border-amber-300/30 bg-amber-400/10 px-3 py-1 text-[11px] font-semibold text-amber-100 sm:text-xs">
                    <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-amber-400"></span>
                    Pos Main Gate · Registrasi Mandiri
                </span>
            </div>
            <h1 class="relative mt-4 max-w-xl text-xl font-bold tracking-tight text-white sm:text-3xl">
                Formulir Pendaftaran Tamu
            </h1>
            <p class="relative mt-1.5 max-w-xl text-xs leading-relaxed text-slate-300 sm:mt-2 sm:text-base">
                Isi data kunjungan satu kali untuk mendapatkan QR Code akses selama berada di area PCJL Site BGP. Siapkan identitas asli (KTP/SIM) saat pemeriksaan di pos.
            </p>
            <div class="relative mt-4 grid grid-cols-3 gap-2 border-t border-white/10 pt-3.5 text-[11px] text-slate-300 sm:max-w-md sm:text-xs">
                <div class="flex items-center gap-1.5">
                    <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-amber-400/20 font-bold text-amber-300">1</span>
                    <span class="truncate">Isi Data</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-white/10 font-bold text-slate-200">2</span>
                    <span class="truncate">Dapat QR</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-white/10 font-bold text-slate-200">3</span>
                    <span class="truncate">Scan di Pos</span>
                </div>
            </div>
        </div>

        {{-- Collapsible Short Info --}}
        <details class="group mb-5 overflow-hidden rounded-2xl border border-orange-200/70 bg-white/85 shadow-sm backdrop-blur-sm sm:mb-6">
            <summary class="flex cursor-pointer list-none items-center justify-between gap-3 px-4 py-3 text-left transition hover:bg-orange-50/50 [&::-webkit-details-marker]:hidden">
                <span class="flex min-w-0 items-center gap-2.5">
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-orange-100 text-red-700">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                        </svg>
                    </span>
                    <span class="truncate text-xs font-bold text-slate-800 sm:text-sm">Informasi Singkat Kunjungan · Site BGP</span>
                </span>
                <svg class="h-4 w-4 shrink-0 text-slate-400 transition duration-200 group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                </svg>
            </summary>
            <div class="border-t border-slate-100 bg-stone-50/70 px-4 py-3.5 text-xs leading-relaxed text-slate-600 sm:px-5 sm:text-sm">
                <p>
                    Sistem ini digunakan untuk pencatatan kunjungan resmi di lingkungan <strong class="font-semibold text-slate-800">PetroChina International Jabung Ltd — Site BGP</strong> guna mendukung ketertiban akses dan keselamatan kerja.
                </p>
                <ul class="mt-2.5 grid grid-cols-1 gap-1.5 sm:grid-cols-2">
                    <li class="flex items-start gap-2">
                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-red-700"></span>
                        <span>Bawa kartu identitas asli (KTP/SIM/Paspor) yang sesuai data pendaftaran.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-red-700"></span>
                        <span>Tujuan <strong>Area Operasional</strong> wajib diverifikasi di Pos Area Operasional.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-amber-500"></span>
                        <span>Tunjukkan kembali QR Code di <strong>Main Gate</strong> saat selesai berkunjung.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-amber-500"></span>
                        <span>QR Code hanya berisi token acak dan tidak menyimpan data pribadi Anda.</span>
                    </li>
                </ul>
            </div>
        </details>

        {{-- Form Card --}}
        <form id="form-pendaftaran" action="{{ route('pendaftaran.store') }}" method="POST"
              class="glass-panel rounded-3xl p-3.5 sm:p-6 lg:p-8 space-y-4 sm:space-y-5">
            @csrf

            <div class="flex items-center gap-3 rounded-2xl bg-stone-50 p-3 sm:px-4">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-orange-100 text-orange-800 sm:h-10 sm:w-10">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM4.5 21a7.5 7.5 0 0 1 15 0" /></svg>
                </div>
                <div class="min-w-0 flex-1"><p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 sm:text-xs">Pendaftaran singkat</p><p class="mt-0.5 text-xs font-semibold text-slate-800 sm:text-sm">Lengkapi identitas dan detail kunjungan Anda.</p></div>
               
            </div>

            {{-- Section 1: Data Identitas --}}
            <div class="rounded-2xl border border-slate-100 bg-white p-1 sm:p-2">
                <div class="mb-4 flex items-center gap-3 border-b border-slate-100 px-3 pb-3 pt-2 sm:px-4">
                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-red-700 text-xs font-bold text-white shadow-sm">1</span>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">Identitas Pengunjung</h2>
                        <p class="text-xs text-slate-500">Pastikan sesuai dengan kartu identitas fisik (KTP/SIM/Paspor).</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 px-3 pb-3 sm:grid-cols-2 sm:px-4 sm:pb-4">
                    <div class="sm:col-span-2">
                        <label for="nama" class="block text-sm font-semibold text-slate-700">
                            Nama Lengkap <span class="text-rose-600">*</span>
                        </label>
                        <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required
                               placeholder="Contoh: Andi Pratama"
                               class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-base text-slate-900 placeholder:text-slate-400 focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 focus:outline-none sm:text-sm @error('nama') border-rose-400 @enderror">
                        @error('nama')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="instansi" class="block text-sm font-semibold text-slate-700">
                            Asal Instansi / Perusahaan <span class="text-rose-600">*</span>
                        </label>
                        <input type="text" id="instansi" name="instansi" value="{{ old('instansi') }}" required
                               placeholder="Contoh: PT Mitra Energi Nusantara"
                               class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-base text-slate-900 placeholder:text-slate-400 focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 focus:outline-none sm:text-sm @error('instansi') border-rose-400 @enderror">
                        @error('instansi')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="nomor_identitas" class="block text-sm font-semibold text-slate-700">
                            Nomor Identitas (KTP/SIM) <span class="text-rose-600">*</span>
                        </label>
                        <input type="text" id="nomor_identitas" name="nomor_identitas" value="{{ old('nomor_identitas') }}" required
                               placeholder="Contoh: 1571011205940001"
                               class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-base text-slate-900 placeholder:text-slate-400 focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 focus:outline-none sm:text-sm @error('nomor_identitas') border-rose-400 @enderror">
                        @error('nomor_identitas')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="nomor_hp" class="block text-sm font-semibold text-slate-700">
                            Nomor HP / WhatsApp <span class="text-rose-600">*</span>
                        </label>
                        <input type="tel" id="nomor_hp" name="nomor_hp" value="{{ old('nomor_hp') }}" required
                               placeholder="Contoh: 081234567890"
                               class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-base text-slate-900 placeholder:text-slate-400 focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 focus:outline-none sm:text-sm @error('nomor_hp') border-rose-400 @enderror">
                        @error('nomor_hp')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Section 2: Detail Kunjungan --}}
            <div class="rounded-2xl border border-slate-100 bg-white p-1 sm:p-2">
                <div class="mb-4 flex items-center gap-3 border-b border-slate-100 px-3 pb-3 pt-2 sm:px-4">
                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-red-700 text-xs font-bold text-white shadow-sm">2</span>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">Detail Kunjungan</h2>
                        <p class="text-xs text-slate-500">Pilih area tujuan serta pihak yang akan ditemui.</p>
                    </div>
                </div>

                <div class="space-y-4 px-3 pb-3 sm:px-4 sm:pb-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Area Tujuan <span class="text-rose-600">*</span>
                        </label>
                        <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-3">
                            @foreach ($daftarArea as $nilai => $label)
                                @php
                                    $checked = old('area_tujuan') === $nilai;
                                    $areaHint = match ($nilai) {
                                        'Office' => '',
                                        'Camp' => '',
                                        default => '',
                                    };
                                @endphp
                                <label class="relative flex cursor-pointer items-center gap-3 rounded-2xl border border-slate-200 bg-white p-3 transition duration-200 hover:-translate-y-0.5 hover:border-orange-300 hover:shadow-md has-[:checked]:border-red-700 has-[:checked]:bg-red-50 has-[:checked]:ring-1 has-[:checked]:ring-red-700 sm:p-3.5">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $nilai === 'Office' ? 'bg-orange-100 text-orange-800' : ($nilai === 'Camp' ? 'bg-violet-100 text-violet-800' : 'bg-amber-100 text-amber-900') }}">
                                        @if ($nilai === 'Office')
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M5.25 21V7.5A2.25 2.25 0 0 1 7.5 5.25h9A2.25 2.25 0 0 1 18.75 7.5V21M9 9.75h.008v.008H9V9.75Zm0 3h.008v.008H9v-.008Zm0 3h.008v.008H9v-.008Zm6-6h.008v.008H15V9.75Zm0 3h.008v.008H15v-.008Zm0 3h.008v.008H15v-.008Z" /></svg>
                                        @elseif ($nilai === 'Camp')
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m3.75 10.5 8.25-6.75 8.25 6.75v9.75a.75.75 0 0 1-.75.75H4.5a.75.75 0 0 1-.75-.75V10.5ZM9 21v-6h6v6" /></svg>
                                        @else
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s6-5.25 6-11.25a6 6 0 1 0-12 0C6 15.75 12 21 12 21Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M12 12.75a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" /></svg>
                                        @endif
                                    </span>
                                    <span class="flex min-w-0 flex-1 items-center justify-between gap-2">
                                        <span class="min-w-0">
                                            <span class="block text-sm font-bold text-slate-900">{{ $nilai }}</span>
                                            <span class="block truncate text-[11px] text-slate-500">{{ $areaHint }}</span>
                                        </span>
                                        <input type="radio" name="area_tujuan" value="{{ $nilai }}" @checked($checked) required
                                               class="h-4 w-4 shrink-0 border-slate-300 text-red-700 focus:ring-red-700">
                                    </span>
                                </label>
                            @endforeach
                        </div>
                        @error('area_tujuan')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="pihak_dituju" class="block text-sm font-semibold text-slate-700">
                                Pihak / Bagian yang Dituju <span class="text-rose-600">*</span>
                            </label>
                            <input type="text" id="pihak_dituju" name="pihak_dituju" value="{{ old('pihak_dituju') }}" required
                                   placeholder="Contoh: Departemen HSE / Bpk. Agus"
                                   class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-base text-slate-900 placeholder:text-slate-400 focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 focus:outline-none sm:text-sm @error('pihak_dituju') border-rose-400 @enderror">
                            @error('pihak_dituju')
                                <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="tanggal_kunjungan" class="block text-sm font-semibold text-slate-700">
                                Tanggal Kunjungan <span class="text-rose-600">*</span>
                            </label>
                            <input type="date" id="tanggal_kunjungan" name="tanggal_kunjungan"
                                   value="{{ old('tanggal_kunjungan', today()->toDateString()) }}"
                                   min="{{ today()->toDateString() }}" required
                                   class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-base text-slate-900 focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 focus:outline-none sm:text-sm @error('tanggal_kunjungan') border-rose-400 @enderror">
                            @error('tanggal_kunjungan')
                                <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <label for="tujuan" class="block text-sm font-semibold text-slate-700">
                                Tujuan / Keperluan Kunjungan <span class="text-rose-600">*</span>
                            </label>
                            <span id="tujuan-counter" class="text-[11px] font-medium text-slate-400">0/500</span>
                        </div>
                        <textarea id="tujuan" name="tujuan" rows="3" maxlength="500" required
                                  placeholder="Jelaskan keperluan kunjungan Anda secara singkat dan jelas..."
                                  class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-base text-slate-900 placeholder:text-slate-400 focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 focus:outline-none sm:text-sm @error('tujuan') border-rose-400 @enderror">{{ old('tujuan') }}</textarea>
                        @error('tujuan')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Section 3: Persetujuan Data Pribadi (FR-17) --}}
            <div class="rounded-2xl border border-orange-100 bg-orange-50/60 p-4 sm:p-5">
                <label class="flex items-start gap-3 cursor-pointer">
                    <input type="checkbox" name="persetujuan_data" value="1" @checked(old('persetujuan_data')) required
                           class="mt-0.5 h-4 w-4 rounded border-slate-300 text-red-700 focus:ring-red-700">
                    <span class="text-xs leading-relaxed text-slate-600 sm:text-sm">
                        Saya menyatakan bahwa data yang diisikan adalah benar dan menyetujui pengolahan data pribadi ini untuk keperluan keamanan dan pencatatan kunjungan di lingkungan <strong class="font-semibold text-slate-800">PCJL Site BGP</strong>.
                    </span>
                </label>
                @error('persetujuan_data')
                    <p class="mt-1.5 pl-7 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Submit --}}
            <div class="flex flex-col gap-3 rounded-2xl bg-slate-950 p-4 text-white sm:flex-row sm:items-center sm:justify-between sm:px-5">
                <p class="text-xs leading-relaxed text-slate-300 sm:max-w-xs">
                    QR Code hanya berisi token acak dan tidak menyimpan data pribadi Anda.
                </p>
                <button type="submit" id="btn-submit-daftar"
                        class="inline-flex min-h-[48px] w-full items-center justify-center gap-2 rounded-xl bg-amber-400 px-6 py-3 text-sm font-bold text-slate-950 shadow-lg shadow-black/20 transition hover:bg-amber-300 active:scale-[.99] focus:ring-2 focus:ring-amber-300/50 focus:outline-none disabled:opacity-60 sm:w-auto">
                    <span id="btn-submit-label">Daftar &amp; Buat QR Code</span>
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const tujuan = document.getElementById('tujuan');
            const counter = document.getElementById('tujuan-counter');
            const updateCounter = () => {
                if (tujuan && counter) counter.textContent = `${tujuan.value.length}/500`;
            };
            tujuan?.addEventListener('input', updateCounter);
            updateCounter();

            const form = document.getElementById('form-pendaftaran');
            const submitBtn = document.getElementById('btn-submit-daftar');
            const submitLabel = document.getElementById('btn-submit-label');
            form?.addEventListener('submit', () => {
                if (submitBtn && submitLabel) {
                    submitBtn.disabled = true;
                    submitLabel.textContent = 'Membuat QR Code...';
                }
            });
        });
    </script>
</x-layouts.publik>
