<x-layouts.panel title="Kelola Pengguna">
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        {{-- Form Tambah Pengguna --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs h-fit">
            <h2 class="text-base font-bold text-slate-900">Tambah Akun Baru</h2>
            <p class="mt-0.5 text-xs text-slate-500">Buat akun Admin atau Petugas yang terikat pada satu pos.</p>

            <form action="{{ route('admin.pengguna.store') }}" method="POST" class="mt-4 space-y-3.5">
                @csrf
                <div>
                    <label for="add-nama" class="block text-xs font-semibold text-slate-700">Nama Lengkap</label>
                    <input type="text" id="add-nama" name="nama" value="{{ old('nama') }}" required
                           class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-900">
                </div>
                <div>
                    <label for="add-username" class="block text-xs font-semibold text-slate-700">Username</label>
                    <input type="text" id="add-username" name="username" value="{{ old('username') }}" required
                           class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-900">
                </div>
                <div>
                    <label for="add-password" class="block text-xs font-semibold text-slate-700">Kata Sandi</label>
                    <input type="password" id="add-password" name="kata_sandi" required minlength="6"
                           class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-900">
                </div>
                <div>
                    <label for="add-peran" class="block text-xs font-semibold text-slate-700">Peran</label>
                    <select id="add-peran" name="peran"
                            onchange="document.getElementById('add-pos-wrap').classList.toggle('hidden', this.value === 'admin')"
                            class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-900">
                        <option value="petugas" @selected(old('peran', 'petugas') === 'petugas')>Petugas Keamanan</option>
                        <option value="admin" @selected(old('peran') === 'admin')>Administrator</option>
                    </select>
                </div>
                <div id="add-pos-wrap" class="{{ old('peran') === 'admin' ? 'hidden' : '' }}">
                    <label for="add-pos" class="block text-xs font-semibold text-slate-700">Pos Penugasan</label>
                    <select id="add-pos" name="pos_id" class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-900">
                        <option value="">-- Pilih Pos --</option>
                        @foreach ($posList as $p)
                            <option value="{{ $p->id }}" @selected(old('pos_id') == $p->id)>{{ $p->nama_pos }} ({{ $p->jenis }})</option>
                        @endforeach
                    </select>
                </div>
                <label class="flex items-center gap-2 text-xs text-slate-700">
                    <input type="checkbox" name="aktif" value="1" checked class="h-4 w-4 rounded border-slate-300 text-teal-700">
                    <span>Akun aktif</span>
                </label>

                <button type="submit" class="w-full rounded-xl bg-teal-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-teal-800">
                    Simpan Akun
                </button>
            </form>
        </div>

        {{-- Daftar Pengguna --}}
        <div class="lg:col-span-2 space-y-4">
            <form method="GET" action="{{ route('admin.pengguna.index') }}" class="flex flex-wrap gap-2.5 rounded-2xl border border-slate-200 bg-white p-4 shadow-2xs">
                <input type="text" name="q" value="{{ $filters['q'] }}" placeholder="Cari nama atau username..."
                       class="flex-1 min-w-[180px] rounded-xl border border-slate-300 px-3 py-2 text-sm">
                <select name="peran" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Semua Peran</option>
                    <option value="petugas" @selected($filters['peran'] === 'petugas')>Petugas</option>
                    <option value="admin" @selected($filters['peran'] === 'admin')>Admin</option>
                </select>
                <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white">Filter</button>
            </form>

            <div class="rounded-2xl border border-slate-200 bg-white shadow-2xs divide-y divide-slate-100">
                @forelse ($penggunaList as $akun)
                    <div class="p-4 sm:p-5">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-bold text-slate-900">{{ $akun->nama }}</span>
                                    <span class="rounded-md bg-slate-100 px-2 py-0.5 font-mono text-xs text-slate-600">{{ $akun->username }}</span>
                                    <span class="rounded-full px-2 py-0.5 text-[11px] font-semibold {{ $akun->aktif ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                        {{ $akun->aktif ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </div>
                                <div class="mt-1 text-xs text-slate-500">
                                    {{ $akun->isAdmin() ? 'Administrator Sistem' : ($akun->pos ? $akun->pos->nama_pos.' ('.$akun->pos->jenis.')' : 'Belum terikat pos') }}
                                </div>
                            </div>

                            <div class="flex items-center gap-2">
                                <button type="button"
                                        onclick="document.getElementById('edit-user-{{ $akun->id }}').classList.toggle('hidden')"
                                        class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                    Ubah
                                </button>
                                @if ($akun->id !== auth()->id())
                                    <form action="{{ route('admin.pengguna.toggle', $akun) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="rounded-lg border px-3 py-1.5 text-xs font-semibold {{ $akun->aktif ? 'border-rose-200 text-rose-700 hover:bg-rose-50' : 'border-emerald-200 text-emerald-700 hover:bg-emerald-50' }}">
                                            {{ $akun->aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>

                        {{-- Inline Edit Form --}}
                        <form id="edit-user-{{ $akun->id }}" action="{{ route('admin.pengguna.update', $akun) }}" method="POST"
                              class="hidden mt-4 rounded-xl border border-slate-200 bg-slate-50 p-4 space-y-3">
                            @csrf
                            @method('PUT')
                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600">Nama</label>
                                    <input type="text" name="nama" value="{{ $akun->nama }}" required class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600">Username</label>
                                    <input type="text" name="username" value="{{ $akun->username }}" required class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600">Peran</label>
                                    <select name="peran" class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
                                        <option value="petugas" @selected($akun->peran === 'petugas')>Petugas</option>
                                        <option value="admin" @selected($akun->peran === 'admin')>Admin</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600">Pos (Untuk Petugas)</label>
                                    <select name="pos_id" class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
                                        <option value="">-- Tidak Ada --</option>
                                        @foreach ($posList as $p)
                                            <option value="{{ $p->id }}" @selected($akun->pos_id == $p->id)>{{ $p->nama_pos }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600">Kata Sandi Baru (Opsional)</label>
                                    <input type="password" name="kata_sandi" minlength="6" placeholder="Kosongkan jika tidak diubah" class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
                                </div>
                                <div class="flex items-end pb-1.5">
                                    <label class="flex items-center gap-2 text-xs font-medium text-slate-700">
                                        <input type="checkbox" name="aktif" value="1" @checked($akun->aktif) class="h-4 w-4 rounded border-slate-300 text-teal-700">
                                        <span>Status Aktif</span>
                                    </label>
                                </div>
                            </div>
                            <div class="flex justify-end gap-2">
                                <button type="button" onclick="document.getElementById('edit-user-{{ $akun->id }}').classList.add('hidden')" class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-600">Batal</button>
                                <button type="submit" class="rounded-lg bg-teal-700 px-3.5 py-1.5 text-xs font-semibold text-white">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                @empty
                    <div class="p-8 text-center text-sm text-slate-500">Tidak ada akun pengguna ditemukan.</div>
                @endforelse

                @if ($penggunaList->hasPages())
                    <div class="p-4">{{ $penggunaList->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</x-layouts.panel>
