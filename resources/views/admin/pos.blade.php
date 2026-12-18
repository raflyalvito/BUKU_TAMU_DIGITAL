<x-layouts.panel title="Kelola Pos Keamanan">
    <div class="mb-4 flex flex-col justify-between gap-2 sm:mb-5 sm:flex-row sm:items-end">
        <div>
            <p class="text-xs font-bold uppercase tracking-[.14em] text-red-700">Konfigurasi operasional</p>
            <p class="mt-1 text-xs text-slate-600 sm:text-sm">Atur titik penjagaan yang dapat digunakan untuk penugasan petugas dan verifikasi.</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="inline-flex w-fit items-center rounded-full bg-orange-50 px-3 py-1.5 text-xs font-bold text-orange-800">{{ $posList->count() }} pos</span>
            <a href="#daftar-pos" class="inline-flex items-center rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50 lg:hidden">
                Daftar Pos &darr;
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-5 lg:grid-cols-3 lg:gap-6">
        {{-- Tambah Pos --}}
        <div class="h-fit rounded-3xl border border-slate-200 bg-white p-4 shadow-xl shadow-slate-950/[.05] sm:p-5">
            <h2 class="text-base font-bold text-slate-900">Tambah Pos Baru</h2>
            <p class="mt-0.5 text-xs text-slate-500">Daftarkan titik pencatatan Main Gate atau Pos Area Operasional.</p>

            <form action="{{ route('admin.pos.store') }}" method="POST" class="mt-4 space-y-3.5">
                @csrf
                <div>
                    <label for="nama_pos" class="block text-xs font-semibold text-slate-700">Nama Pos</label>
                    <input type="text" id="nama_pos" name="nama_pos" value="{{ old('nama_pos') }}" required
                           placeholder="Contoh: Pos Area Operasional Gate 2"
                           class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2.5 text-base sm:py-2 sm:text-sm">
                </div>
                <div>
                    <label for="jenis" class="block text-xs font-semibold text-slate-700">Jenis Pos</label>
                    <select id="jenis" name="jenis" required class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2.5 text-base sm:py-2 sm:text-sm">
                        <option value="Main Gate">Main Gate</option>
                        <option value="Area Operasional">Area Operasional (Hak Verifikasi QR)</option>
                    </select>
                </div>
                <div>
                    <label for="keterangan" class="block text-xs font-semibold text-slate-700">Keterangan (Opsional)</label>
                    <input type="text" id="keterangan" name="keterangan" value="{{ old('keterangan') }}"
                           placeholder="Lokasi atau catatan singkat pos"
                           class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2.5 text-base sm:py-2 sm:text-sm">
                </div>
                <label class="flex items-center gap-2.5 py-1 text-xs text-slate-700">
                    <input type="checkbox" name="aktif" value="1" checked class="h-4 w-4 rounded border-slate-300 text-teal-700">
                    <span>Pos aktif</span>
                </label>

                <button type="submit" class="min-h-[44px] w-full rounded-xl bg-teal-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-teal-800">
                    Simpan Pos
                </button>
            </form>
        </div>

        {{-- Daftar Pos --}}
        <div id="daftar-pos" class="lg:col-span-2 divide-y divide-slate-100 rounded-2xl border border-slate-200 bg-white shadow-2xs">
            @forelse ($posList as $pos)
                <div class="p-4 sm:p-5">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex min-w-0 items-start gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $pos->isAreaOperasional() ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-700' }}">
                                @if ($pos->isAreaOperasional())
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" /></svg>
                                @else
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" /></svg>
                                @endif
                            </span>
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
                                    <span class="break-words font-bold text-slate-900">{{ $pos->nama_pos }}</span>
                                    <span class="rounded-md px-2 py-0.5 text-[11px] font-semibold ring-1 ring-inset {{ $pos->isAreaOperasional() ? 'bg-amber-50 text-amber-900 ring-amber-600/20' : 'bg-slate-100 text-slate-700 ring-slate-500/20' }}">
                                        {{ $pos->jenis }}
                                    </span>
                                    <span class="rounded-full px-2 py-0.5 text-[11px] font-semibold {{ $pos->aktif ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                        {{ $pos->aktif ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </div>
                                <p class="mt-1 break-words text-xs text-slate-500">{{ $pos->keterangan ?: 'Tidak ada keterangan tambahan.' }}</p>
                                <div class="mt-1.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-500">
                                    <span>{{ $pos->users_count }} petugas terikat</span>
                                    <span class="text-slate-300">&bull;</span>
                                    <span>{{ $pos->verifikasi_count }} verifikasi tercatat</span>
                                    @if ($pos->aktif && $pos->users_count === 0)
                                        <span class="rounded-md bg-amber-50 px-2 py-0.5 text-[11px] font-semibold text-amber-800">Belum ada petugas</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-2 sm:flex sm:shrink-0 sm:items-center">
                            <button type="button"
                                    onclick="document.getElementById('edit-pos-{{ $pos->id }}').classList.toggle('hidden')"
                                    class="inline-flex min-h-[38px] items-center justify-center rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                Ubah
                            </button>
                            <form action="{{ route('admin.pos.toggle', $pos) }}" method="POST"
                                  data-confirm="Status {{ $pos->nama_pos }} akan {{ $pos->aktif ? 'dinonaktifkan' : 'diaktifkan' }}. Perubahan ini dapat dibatalkan dari halaman ini."
                                  data-confirm-title="{{ $pos->aktif ? 'Nonaktifkan pos ini?' : 'Aktifkan pos ini?' }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        class="inline-flex min-h-[38px] w-full items-center justify-center rounded-lg border px-3 py-1.5 text-xs font-semibold {{ $pos->aktif ? 'border-rose-200 text-rose-700 hover:bg-rose-50' : 'border-emerald-200 text-emerald-700 hover:bg-emerald-50' }}">
                                    {{ $pos->aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                        </div>
                    </div>

                    <form id="edit-pos-{{ $pos->id }}" action="{{ route('admin.pos.update', $pos) }}" method="POST"
                          class="hidden mt-4 space-y-3 rounded-xl border border-slate-200 bg-slate-50 p-3.5 sm:p-4">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <div>
                                <label class="block text-xs font-semibold text-slate-600">Nama Pos</label>
                                <input type="text" name="nama_pos" value="{{ $pos->nama_pos }}" required class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-base sm:py-1.5 sm:text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-600">Jenis Pos</label>
                                <select name="jenis" class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-base sm:py-1.5 sm:text-sm">
                                    <option value="Main Gate" @selected($pos->jenis === 'Main Gate')>Main Gate</option>
                                    <option value="Area Operasional" @selected($pos->jenis === 'Area Operasional')>Area Operasional</option>
                                </select>
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-semibold text-slate-600">Keterangan</label>
                                <input type="text" name="keterangan" value="{{ $pos->keterangan }}" class="mt-1 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-base sm:py-1.5 sm:text-sm">
                            </div>
                            <div>
                                <label class="flex items-center gap-2 text-xs font-medium text-slate-700">
                                    <input type="checkbox" name="aktif" value="1" @checked($pos->aktif) class="h-4 w-4 rounded border-slate-300 text-teal-700">
                                    <span>Status Aktif</span>
                                </label>
                            </div>
                        </div>
                        <div class="flex justify-end gap-2">
                            <button type="button" onclick="document.getElementById('edit-pos-{{ $pos->id }}').classList.add('hidden')" class="inline-flex min-h-[38px] items-center rounded-lg border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-semibold text-slate-600">Batal</button>
                            <button type="submit" class="inline-flex min-h-[38px] items-center rounded-lg bg-teal-700 px-4 py-1.5 text-xs font-semibold text-white hover:bg-teal-800">Simpan</button>
                        </div>
                    </form>
                </div>
            @empty
                <div class="p-8 text-center text-sm text-slate-500">Belum ada data pos.</div>
            @endforelse
        </div>
    </div>
</x-layouts.panel>
