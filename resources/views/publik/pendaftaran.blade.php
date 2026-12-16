<x-layouts.publik title="Pendaftaran Tamu · PCJL Site BGP">
    <div class="mx-auto max-w-2xl">
        {{-- Hero Header --}}
        <div class="mb-6 text-center sm:mb-8">
            <span class="inline-flex items-center gap-1.5 rounded-full border border-teal-200 bg-teal-50 px-3 py-1 text-xs font-semibold text-teal-800">
                <span class="h-1.5 w-1.5 rounded-full bg-teal-600"></span>
                Pos Main Gate · Registrasi Mandiri
            </span>
            <h1 class="mt-3 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                Formulir Pendaftaran Tamu
            </h1>
            <p class="mt-2 text-sm text-slate-600 sm:text-base">
                Isi data kunjungan satu kali untuk mendapatkan QR Code akses selama berada di area PCJL Site BGP.
            </p>
        </div>

        {{-- Form Card --}}
        <form action="{{ route('pendaftaran.store') }}" method="POST"
              class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-xs sm:p-8 space-y-7">
            @csrf

            {{-- Section 1: Data Identitas --}}
            <div>
                <div class="mb-4 flex items-center gap-2.5 border-b border-slate-100 pb-3">
                    <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-teal-50 text-xs font-bold text-teal-700">1</span>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">Identitas Pengunjung</h2>
                        <p class="text-xs text-slate-500">Pastikan sesuai dengan kartu identitas fisik (KTP/SIM/Paspor).</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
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
            <div>
                <div class="mb-4 flex items-center gap-2.5 border-b border-slate-100 pb-3">
                    <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-teal-50 text-xs font-bold text-teal-700">2</span>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">Detail Kunjungan</h2>
                        <p class="text-xs text-slate-500">Pilih area tujuan serta pihak yang akan ditemui.</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Area Tujuan <span class="text-rose-600">*</span>
                        </label>
                        <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-3">
                            @foreach ($daftarArea as $nilai => $label)
                                @php
                                    $checked = old('area_tujuan') === $nilai;
                                    $deskripsi = match ($nilai) {
                                        'Office' => 'Tidak perlu verifikasi pos lanjutan',
                                        'Camp' => 'Tidak perlu verifikasi pos lanjutan',
                                        default => 'Wajib pindai QR di Pos Area Operasional',
                                    };
                                @endphp
                                <label class="relative flex cursor-pointer flex-col rounded-xl border p-3.5 transition hover:border-teal-400 has-[:checked]:border-teal-600 has-[:checked]:bg-teal-50/60 has-[:checked]:ring-1 has-[:checked]:ring-teal-600 border-slate-200 bg-white">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-sm font-semibold text-slate-900">{{ $nilai }}</span>
                                        <input type="radio" name="area_tujuan" value="{{ $nilai }}" @checked($checked) required
                                               class="h-4 w-4 text-teal-700 focus:ring-teal-600 border-slate-300">
                                    </div>
                                    <span class="mt-1 text-xs text-slate-500">{{ $deskripsi }}</span>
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
                        <label for="tujuan" class="block text-sm font-semibold text-slate-700">
                            Tujuan / Keperluan Kunjungan <span class="text-rose-600">*</span>
                        </label>
                        <textarea id="tujuan" name="tujuan" rows="3" required
                                  placeholder="Jelaskan keperluan kunjungan Anda secara singkat dan jelas..."
                                  class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-base text-slate-900 placeholder:text-slate-400 focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 focus:outline-none sm:text-sm @error('tujuan') border-rose-400 @enderror">{{ old('tujuan') }}</textarea>
                        @error('tujuan')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Section 3: Persetujuan Data Pribadi (FR-17) --}}
            <div class="rounded-xl border border-slate-200 bg-slate-50/80 p-4">
                <label class="flex items-start gap-3 cursor-pointer">
                    <input type="checkbox" name="persetujuan_data" value="1" @checked(old('persetujuan_data')) required
                           class="mt-0.5 h-4 w-4 rounded border-slate-300 text-teal-700 focus:ring-teal-600">
                    <span class="text-xs leading-relaxed text-slate-600 sm:text-sm">
                        Saya menyatakan bahwa data yang diisikan adalah benar dan menyetujui pengolahan data pribadi ini untuk keperluan keamanan dan pencatatan kunjungan di lingkungan <strong class="font-semibold text-slate-800">PCJL Site BGP</strong>.
                    </span>
                </label>
                @error('persetujuan_data')
                    <p class="mt-1.5 pl-7 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Submit --}}
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-xs text-slate-500">
                    QR Code hanya menyimpan token acak, bukan data pribadi Anda.
                </p>
                <button type="submit"
                        class="inline-flex min-h-[46px] items-center justify-center gap-2 rounded-xl bg-teal-700 px-6 py-3 text-sm font-semibold text-white shadow-xs transition hover:bg-teal-800 focus:ring-2 focus:ring-teal-600/30 focus:outline-none">
                    <span>Daftar &amp; Buat QR Code</span>
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </button>
            </div>
        </form>
    </div>
</x-layouts.publik>
