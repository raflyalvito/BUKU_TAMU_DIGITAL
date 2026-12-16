<?php

namespace App\Http\Controllers;

use App\Models\Pos;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PosController extends Controller
{
    public function index(): View
    {
        $posList = Pos::withCount(['users', 'verifikasi'])
            ->orderBy('jenis')
            ->orderBy('nama_pos')
            ->get();

        return view('admin.pos', [
            'posList' => $posList,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_pos' => ['required', 'string', 'min:2', 'max:100'],
            'jenis' => ['required', Rule::in(['Main Gate', 'Area Operasional'])],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'aktif' => ['nullable', 'boolean'],
        ], [
            'nama_pos.required' => 'Nama pos wajib diisi.',
            'jenis.required' => 'Jenis pos wajib dipilih.',
            'jenis.in' => 'Jenis pos tidak valid.',
        ]);

        $pos = Pos::create([
            'nama_pos' => trim($validated['nama_pos']),
            'jenis' => $validated['jenis'],
            'keterangan' => isset($validated['keterangan']) ? trim($validated['keterangan']) : null,
            'aktif' => $request->boolean('aktif', true),
        ]);

        return back()->with('sukses', "Pos {$pos->nama_pos} berhasil ditambahkan.");
    }

    public function update(Request $request, Pos $pos): RedirectResponse
    {
        $validated = $request->validate([
            'nama_pos' => ['required', 'string', 'min:2', 'max:100'],
            'jenis' => ['required', Rule::in(['Main Gate', 'Area Operasional'])],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'aktif' => ['nullable', 'boolean'],
        ], [
            'nama_pos.required' => 'Nama pos wajib diisi.',
            'jenis.required' => 'Jenis pos wajib dipilih.',
        ]);

        $pos->update([
            'nama_pos' => trim($validated['nama_pos']),
            'jenis' => $validated['jenis'],
            'keterangan' => isset($validated['keterangan']) ? trim($validated['keterangan']) : null,
            'aktif' => $request->boolean('aktif'),
        ]);

        return back()->with('sukses', "Data pos {$pos->nama_pos} berhasil diperbarui.");
    }

    public function toggleAktif(Pos $pos): RedirectResponse
    {
        $pos->update(['aktif' => ! $pos->aktif]);
        $statusTeks = $pos->aktif ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('sukses', "Pos {$pos->nama_pos} berhasil {$statusTeks}.");
    }
}
