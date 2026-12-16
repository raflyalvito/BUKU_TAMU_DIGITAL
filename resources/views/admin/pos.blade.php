<x-layouts.panel title="Kelola Pos Keamanan">
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        {{-- Tambah Pos --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs h-fit">
            <h2 class="text-base font-bold text-slate-900">Tambah Pos Baru</h2>
            <p class="mt-0.5 text-xs text-slate-500">Daftarkan titik pencatatan Main Gate atau Pos Area Operasional.</p>

            <form action="{{ route('admin.pos.store') }}" method="POST" class="mt-4 space-y-3.5">
                @csrf
                <div>
                    <label for="nama_pos" class="block text-xs font-semibold text-slate-700">Nama Pos</label>
                    <input type="text" id="nama_pos" name="nama_pos" value="{{ old('nama_pos') }}" required
                           placeholder="Contoh: Pos Area Operasional Gate 2"
                           class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label for="jenis" class="block text-xs font-semibold text-slate-700">Jenis Pos</label>
                    <select id="jenis" name="jenis" required class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        <option value="Main Gate">Main Gate</option>
                        <option value="Area Operasional">Area Operasional (Hak Verifikasi QR)</option>
                    </select>
                </div>
                <div>
                    <label for="keterangan" class="block text-xs font-semibold text-slate-700">Keterangan (Opsional)</label>
                    <input type="text" id="keterangan" name="keterangan" value="{{ old('keterangan') }}"
                           placeholder="Lokasi atau catatan singkat pos"
                           class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <label class="flex items-center gap-2 text-xs text-slate-700">
                    <input type="checkbox" name="aktif" value="1" checked class="h-4 w-4 rounded border-slate-300 text-teal-700">
                    <span>Pos aktif</span>
                </label>

                <button type="submit" class="w-full rounded-xl bg-teal-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-teal-800">
                    Simpan Pos
                </button>
            </form>
        </div>

        {{-- Daftar Pos --}}
        <div class="lg:col-span-2 rounded-2xl border border-slate-200 bg-white shadow-2xs divide-y divide-slate-100">
            @forelse ($posList as $pos)
                <div class="p-4 sm:p-5">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-bold text-slate-900">{{ $pos->nama_pos }}</span>
                                <span class="rounded-md px-2 py-0.5 text-xs font-semibold {{ $pos->isAreaOperasional() ? 'bg-amber-50 text-amber-800' : 'bg-teal-50 text-teal-700' }}">
                                    {{ $pos->jenis }}
                                </span>
                                <span class="rounded-full px-2 py-0.5 text-[11px] font-semibold {{ $pos->aktif ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                    {{ $pos->aktif ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </div>
                            <p class="mt-1 text-xs text-slate-500">{{ $pos->keterangan ?: 'Tidak ada keterangan tambahan.' }}</p>
                            <div class="mt-1.5 flex gap-3 text-xs text-slate-500">
                                <span>{{ $pos->users_count }} petugas terikat</span>
                                <span>&bull;</span>
                                <span>{{ $pos->verifikasi_count }} verifikasi tercatat</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <button type="button"
                                    onclick="document.getElementById('edit-pos-{{ $pos->id }}').classList.toggle('hidden')"
                                    class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                Ubah
                            </button>
                            <form action="{{ route('admin.pos.toggle', $pos) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        class="rounded-lg border px-3 py-1.5 text-xs font-semibold {{ $pos->aktif ? 'border-rose-200 text-rose-700 hover:bg-rose-50' : 'border-emerald-200 text-emerald-700 hover:bg-emerald-50' }}">
                                    {{ $pos->aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                        </div>
                    </div>

                    <form id="edit-pos-{{ $pos->id }}" action="{{ route('admin.pos.update', $pos) }}" method="POST"
                          class="hidden mt-4 rounded-xl border border-slate-200 bg-slate-50 p-4 space-y-3">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <div>
                                <label class="block text-xs font-semibold text-slate-600">Nama Pos</label>
                                <input type="text" name="nama_pos" value="{{ $pos->nama_pos }}" required class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-600">Jenis Pos</label>
                                <select name="jenis" class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
                                    <option value="Main Gate" @selected($pos->jenis === 'Main Gate')>Main Gate</option>
                                    <option value="Area Operasional" @selected($pos->jenis === 'Area Operasional')>Area Operasional</option>
                                </select>
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-semibold text-slate-600">Keterangan</label>
                                <input type="text" name="keterangan" value="{{ $pos->keterangan }}" class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
                            </div>
                            <div>
                                <label class="flex items-center gap-2 text-xs font-medium text-slate-700">
                                    <input type="checkbox" name="aktif" value="1" @checked($pos->aktif) class="h-4 w-4 rounded border-slate-300 text-teal-700">
                                    <span>Status Aktif</span>
                                </label>
                            </div>
                        </div>
                        <div class="flex justify-end gap-2">
                            <button type="button" onclick="document.getElementById('edit-pos-{{ $pos->id }}').classList.add('hidden')" class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-600">Batal</button>
                            <button type="submit" class="rounded-lg bg-teal-700 px-3.5 py-1.5 text-xs font-semibold text-white">Simpan</button>
                        </div>
                    </form>
                </div>
            @empty
                <div class="p-8 text-center text-sm text-slate-500">Belum ada data pos.</div>
            @endforelse
        </div>
    </div>
</x-layouts.panel>
