<x-layouts.publik title="Login Petugas & Admin · PCJL Site BGP">
    <div class="mx-auto max-w-md py-4 sm:py-8">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
            <div class="mb-6 text-center">
                <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-teal-50 text-teal-700">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                    </svg>
                </div>
                <h1 class="text-xl font-bold text-slate-900">Masuk ke Portal Sistem</h1>
                <p class="mt-1 text-sm text-slate-500">Khusus Petugas Pos Keamanan &amp; Administrator</p>
            </div>

            <form action="{{ route('login.proses') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="username" class="block text-sm font-semibold text-slate-700">Username</label>
                    <input type="text" id="username" name="username" value="{{ old('username') }}" required autofocus
                           placeholder="Masukkan username"
                           class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-base text-slate-900 placeholder:text-slate-400 focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 focus:outline-none sm:text-sm">
                </div>

                <div>
                    <label for="kata_sandi" class="block text-sm font-semibold text-slate-700">Kata Sandi</label>
                    <div class="relative mt-1.5">
                        <input type="password" id="kata_sandi" name="kata_sandi" required
                               placeholder="Masukkan kata sandi"
                               class="block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 pr-11 text-base text-slate-900 placeholder:text-slate-400 focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 focus:outline-none sm:text-sm">
                        <button type="button" onclick="const i = document.getElementById('kata_sandi'); i.type = i.type === 'password' ? 'text' : 'password';"
                                class="absolute inset-y-0 right-0 flex items-center px-3 text-xs font-medium text-slate-500 hover:text-slate-800">
                            Lihat
                        </button>
                    </div>
                </div>

                <label class="flex items-center gap-2 text-xs text-slate-600 cursor-pointer">
                    <input type="checkbox" name="ingat_saya" value="1" class="h-4 w-4 rounded border-slate-300 text-teal-700 focus:ring-teal-600">
                    <span>Ingat sesi login di perangkat ini</span>
                </label>

                <button type="submit"
                        class="mt-2 inline-flex min-h-[44px] w-full items-center justify-center rounded-xl bg-teal-700 px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-teal-800 focus:ring-2 focus:ring-teal-600/30 focus:outline-none">
                    Masuk
                </button>
            </form>

            <div class="mt-6 border-t border-slate-100 pt-4 text-center">
                <a href="{{ route('pendaftaran.create') }}" class="text-xs font-medium text-slate-500 hover:text-teal-700">
                    &larr; Kembali ke Formulir Pendaftaran Tamu
                </a>
            </div>
        </div>
    </div>
</x-layouts.publik>
