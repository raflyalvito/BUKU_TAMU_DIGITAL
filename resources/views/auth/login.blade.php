<x-layouts.publik title="Masuk Portal Petugas · PCJL Site BGP">
    <div class="mx-auto max-w-5xl py-1 sm:py-6">
        <div class="glass-panel overflow-hidden rounded-3xl lg:grid lg:grid-cols-5">
            <section class="glass-dark relative overflow-hidden px-5 py-6 text-white sm:px-7 sm:py-8 lg:col-span-2 lg:flex lg:min-h-[600px] lg:flex-col lg:justify-between lg:p-9">
                <div class="absolute -left-20 -top-16 h-56 w-56 rounded-full bg-amber-400/20 blur-3xl"></div>
                <div class="absolute -bottom-24 -right-16 h-64 w-64 rounded-full bg-red-600/25 blur-3xl"></div>
                <div class="relative flex items-center gap-3.5 lg:block">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-amber-400 text-slate-950 shadow-lg shadow-black/25 lg:h-12 lg:w-12">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3.75 4.5 7.5v5.25c0 4.142 3.12 7.937 7.5 8.925 4.38-.988 7.5-4.783 7.5-8.925V7.5L12 3.75Z" /><path stroke-linecap="round" stroke-linejoin="round" d="m9.75 12 1.5 1.5 3-3" /></svg>
                    </div>
                    <div class="min-w-0 lg:mt-7">
                        <p class="text-[11px] font-bold uppercase tracking-[.18em] text-amber-300 sm:text-xs">PCJL · Site BGP</p>
                        <h1 class="mt-0.5 text-xl font-bold leading-tight tracking-tight sm:text-2xl lg:mt-3 lg:text-3xl">Portal akses <br class="hidden lg:inline">operasional.</h1>
                    </div>
                </div>
                <p class="relative mt-3 hidden max-w-sm text-sm leading-relaxed text-slate-300 sm:block lg:mt-4">
                    Masuk untuk memverifikasi kunjungan, mencatat pergerakan tamu, dan mengelola operasi buku tamu digital.
                </p>
                <div class="relative mt-5 hidden border-t border-white/10 pt-5 lg:mt-auto lg:block">
                    <div class="flex items-center gap-2 text-xs font-medium text-slate-300">
                        <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                        Sistem pencatatan kunjungan terintegrasi
                    </div>
                    <div class="mt-3 flex flex-wrap gap-1.5 text-[11px] text-slate-300">
                        <span class="rounded-full border border-white/15 bg-white/10 px-2.5 py-0.5">Main Gate</span>
                        <span class="rounded-full border border-white/15 bg-white/10 px-2.5 py-0.5">Area Operasional</span>
                        <span class="rounded-full border border-white/15 bg-white/10 px-2.5 py-0.5">Administrator</span>
                    </div>
                </div>
            </section>

            <section class="p-5 sm:p-8 lg:col-span-3 lg:flex lg:min-h-[600px] lg:flex-col lg:justify-center lg:px-12">
                <div class="mx-auto w-full max-w-md">
                    <div class="mb-5 sm:mb-7">
                        <p class="text-xs font-bold uppercase tracking-[.15em] text-red-700">Akses terproteksi</p>
                        <h2 class="mt-1.5 text-xl font-bold tracking-tight text-slate-900 sm:mt-2 sm:text-2xl">Masuk ke akun Anda</h2>
                        <p class="mt-1 text-xs leading-relaxed text-slate-500 sm:mt-2 sm:text-sm">Gunakan akun petugas atau administrator yang telah terdaftar.</p>
                    </div>
                    <form id="form-login" action="{{ route('login.proses') }}" method="POST" class="space-y-4 sm:space-y-5">
                        @csrf
                        <div>
                            <label for="username" class="block text-sm font-bold text-slate-800">Username</label>
                            <div class="relative mt-1.5 sm:mt-2">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6.75A3.75 3.75 0 1 1 8.25 6.75a3.75 3.75 0 0 1 7.5 0ZM4.5 20.118a7.5 7.5 0 0 1 15 0A17.933 17.933 0 0 1 12 21.75a17.933 17.933 0 0 1-7.5-1.632Z" /></svg>
                                </span>
                                <input type="text" id="username" name="username" value="{{ old('username') }}" required autofocus autocomplete="username" placeholder="Masukkan username"
                                       class="block w-full rounded-2xl border border-slate-300 bg-white py-3 pl-11 pr-4 text-base text-slate-900 placeholder:text-slate-400 focus:border-red-700 focus:ring-4 focus:ring-red-700/10 focus:outline-none sm:text-sm">
                            </div>
                        </div>
                        <div>
                            <div class="flex items-center justify-between">
                                <label for="kata_sandi" class="block text-sm font-bold text-slate-800">Kata sandi</label>
                                <span class="text-xs text-slate-400">Minimal 6 karakter</span>
                            </div>
                            <div class="relative mt-1.5 sm:mt-2">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V7.125a4.5 4.5 0 0 0-9 0V10.5m-.75 10.5h10.5A2.25 2.25 0 0 0 19.5 18.75V12.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6A2.25 2.25 0 0 0 6.75 21Z" /></svg>
                                </span>
                                <input type="password" id="kata_sandi" name="kata_sandi" required autocomplete="current-password" placeholder="Masukkan kata sandi"
                                       class="block w-full rounded-2xl border border-slate-300 bg-white py-3 pl-11 pr-12 text-base text-slate-900 placeholder:text-slate-400 focus:border-red-700 focus:ring-4 focus:ring-red-700/10 focus:outline-none sm:text-sm">
                                <button type="button" id="toggle-password" aria-label="Tampilkan kata sandi"
                                        class="absolute inset-y-0 right-0 flex items-center px-3.5 text-slate-400 transition hover:text-red-700">
                                    <svg id="eye-show" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    </svg>
                                    <svg id="eye-hide" class="hidden h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                                    </svg>
                                </button>
                            </div>
                            <p id="capslock-hint" class="mt-1.5 hidden text-xs font-medium text-amber-700">Caps Lock sedang aktif.</p>
                        </div>
                        <label class="flex cursor-pointer items-center gap-2.5 text-sm text-slate-600">
                            <input type="checkbox" name="ingat_saya" value="1" class="h-4 w-4 rounded border-slate-300 text-red-700 focus:ring-red-700">
                            <span>Ingat sesi di perangkat ini</span>
                        </label>
                        <button type="submit" id="btn-login"
                                class="inline-flex min-h-[50px] w-full items-center justify-center gap-2 rounded-2xl bg-red-700 px-4 py-3 text-sm font-bold text-white shadow-lg shadow-red-900/20 transition hover:bg-red-800 active:scale-[.99] focus:ring-4 focus:ring-red-700/20 focus:outline-none disabled:opacity-60">
                            <span id="btn-login-label">Masuk ke Portal</span>
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                        </button>
                    </form>
                    <div class="mt-6 flex items-center gap-3 sm:mt-7"><span class="h-px flex-1 bg-slate-200"></span><span class="text-[11px] font-medium uppercase tracking-wider text-slate-400">atau</span><span class="h-px flex-1 bg-slate-200"></span></div>
                    <a href="{{ route('pendaftaran.create') }}" class="mt-4 inline-flex min-h-[46px] w-full items-center justify-center rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-bold text-slate-700 transition hover:border-orange-200 hover:bg-orange-50 hover:text-orange-900 sm:mt-5">Kembali ke pendaftaran tamu</a>
                </div>
            </section>
        </div>
    </div>
    <script>
        const pwdInput = document.getElementById('kata_sandi');
        const toggleBtn = document.getElementById('toggle-password');
        const eyeShow = document.getElementById('eye-show');
        const eyeHide = document.getElementById('eye-hide');
        const capsHint = document.getElementById('capslock-hint');

        toggleBtn?.addEventListener('click', () => {
            const shown = pwdInput.type === 'text';
            pwdInput.type = shown ? 'password' : 'text';
            eyeShow?.classList.toggle('hidden', !shown);
            eyeHide?.classList.toggle('hidden', shown);
            toggleBtn.setAttribute('aria-label', shown ? 'Tampilkan kata sandi' : 'Sembunyikan kata sandi');
        });

        pwdInput?.addEventListener('keyup', (e) => {
            if (typeof e.getModifierState === 'function') {
                capsHint?.classList.toggle('hidden', !e.getModifierState('CapsLock'));
            }
        });

        document.getElementById('form-login')?.addEventListener('submit', () => {
            const btn = document.getElementById('btn-login');
            const lbl = document.getElementById('btn-login-label');
            if (btn && lbl) {
                btn.disabled = true;
                lbl.textContent = 'Memeriksa...';
            }
        });
    </script>
</x-layouts.publik>
