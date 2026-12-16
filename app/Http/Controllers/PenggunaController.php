<?php

namespace App\Http\Controllers;

use App\Models\Pos;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PenggunaController extends Controller
{
    public function index(Request $request): View
    {
        $peran = $request->input('peran', '');
        $q = trim((string) $request->input('q', ''));

        $query = User::with('pos')->orderBy('peran')->orderBy('nama');

        if ($peran !== '') {
            $query->where('peran', $peran);
        }

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('nama', 'like', "%{$q}%")
                    ->orWhere('username', 'like', "%{$q}%");
            });
        }

        return view('admin.pengguna', [
            'penggunaList' => $query->paginate(12)->withQueryString(),
            'posList' => Pos::orderBy('jenis')->orderBy('nama_pos')->get(),
            'filters' => [
                'peran' => $peran,
                'q' => $q,
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'min:2', 'max:120'],
            'username' => ['required', 'string', 'min:3', 'max:60', 'alpha_dash', 'unique:users,username'],
            'kata_sandi' => ['required', 'string', 'min:6', 'max:100'],
            'peran' => ['required', Rule::in(['admin', 'petugas'])],
            'pos_id' => ['required_if:peran,petugas', 'nullable', 'exists:pos,id'],
            'aktif' => ['nullable', 'boolean'],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'username.alpha_dash' => 'Username hanya boleh huruf, angka, garis bawah, atau tanda hubung.',
            'kata_sandi.required' => 'Kata sandi wajib diisi.',
            'kata_sandi.min' => 'Kata sandi minimal 6 karakter.',
            'pos_id.required_if' => 'Petugas wajib ditugaskan pada salah satu pos.',
        ]);

        $user = User::create([
            'nama' => trim($validated['nama']),
            'username' => trim($validated['username']),
            'kata_sandi' => $validated['kata_sandi'],
            'peran' => $validated['peran'],
            'pos_id' => $validated['peran'] === 'petugas' ? $validated['pos_id'] : null,
            'aktif' => $request->boolean('aktif', true),
        ]);

        return back()->with('sukses', "Akun {$user->nama} berhasil ditambahkan.");
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'min:2', 'max:120'],
            'username' => ['required', 'string', 'min:3', 'max:60', 'alpha_dash', Rule::unique('users', 'username')->ignore($user->id)],
            'kata_sandi' => ['nullable', 'string', 'min:6', 'max:100'],
            'peran' => ['required', Rule::in(['admin', 'petugas'])],
            'pos_id' => ['required_if:peran,petugas', 'nullable', 'exists:pos,id'],
            'aktif' => ['nullable', 'boolean'],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan pengguna lain.',
            'kata_sandi.min' => 'Kata sandi baru minimal 6 karakter.',
            'pos_id.required_if' => 'Petugas wajib ditugaskan pada salah satu pos.',
        ]);

        $aktifBaru = $request->boolean('aktif');
        if ($user->id === $request->user()->id && ! $aktifBaru) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun yang sedang digunakan sendiri.');
        }

        $dataUpdate = [
            'nama' => trim($validated['nama']),
            'username' => trim($validated['username']),
            'peran' => $validated['peran'],
            'pos_id' => $validated['peran'] === 'petugas' ? $validated['pos_id'] : null,
            'aktif' => $aktifBaru,
        ];

        if (! empty($validated['kata_sandi'])) {
            $dataUpdate['kata_sandi'] = $validated['kata_sandi'];
        }

        $user->update($dataUpdate);

        return back()->with('sukses', "Data akun {$user->nama} berhasil diperbarui.");
    }

    public function toggleAktif(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $user->update(['aktif' => ! $user->aktif]);

        $statusTeks = $user->aktif ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('sukses', "Akun {$user->nama} berhasil {$statusTeks}.");
    }
}
