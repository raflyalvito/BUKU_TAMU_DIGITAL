<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Verifikasi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class VerifikasiController extends Controller
{
    public function store(Request $request, Kunjungan $kunjungan): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'keputusan' => ['required', Rule::in([
                Verifikasi::KEPUTUSAN_DISETUJUI,
                Verifikasi::KEPUTUSAN_DITOLAK,
            ])],
            'catatan' => ['required_if:keputusan,'.Verifikasi::KEPUTUSAN_DITOLAK, 'nullable', 'string', 'max:500'],
        ], [
            'keputusan.required' => 'Keputusan verifikasi wajib dipilih.',
            'keputusan.in' => 'Keputusan verifikasi tidak valid.',
            'catatan.required_if' => 'Alasan penolakan wajib diisi apabila menolak kunjungan.',
            'catatan.max' => 'Catatan maksimal 500 karakter.',
        ]);

        $user = $request->user();

        if (! $user->pos_id) {
            $pesan = 'Akun petugas tidak terikat pada pos manapun.';

            return $request->expectsJson()
                ? response()->json(['ok' => false, 'pesan' => $pesan], 422)
                : back()->with('error', $pesan);
        }

        $hasil = DB::transaction(function () use ($kunjungan, $validated, $user) {
            /** @var Kunjungan $locked */
            $locked = Kunjungan::with('tamu')->lockForUpdate()->findOrFail($kunjungan->id);

            if (! $locked->memerlukanVerifikasiOperasional()) {
                return ['ok' => false, 'pesan' => 'Kunjungan dengan tujuan Office atau Camp tidak memerlukan verifikasi pos area operasional.'];
            }

            if ($locked->sudahDiverifikasi()) {
                return ['ok' => false, 'pesan' => 'Kunjungan ini sudah pernah diverifikasi sebelumnya.'];
            }

            if ($locked->isKedaluwarsa()) {
                return ['ok' => false, 'pesan' => 'QR Code sudah kedaluwarsa dan tidak dapat diverifikasi.'];
            }

            if ($locked->isBelumBerlaku()) {
                return ['ok' => false, 'pesan' => 'QR Code belum berlaku karena tanggal kunjungan bukan hari ini.'];
            }

            $keputusan = $validated['keputusan'];
            $catatan = isset($validated['catatan']) ? trim((string) $validated['catatan']) : null;
            $catatan = $catatan === '' ? null : $catatan;

            Verifikasi::create([
                'kunjungan_id' => $locked->id,
                'pos_id' => $user->pos_id,
                'user_id' => $user->id,
                'keputusan' => $keputusan,
                'catatan' => $catatan,
                'waktu' => now(),
            ]);

            $locked->update([
                'status' => $keputusan === Verifikasi::KEPUTUSAN_DISETUJUI
                    ? Kunjungan::STATUS_DISETUJUI
                    : Kunjungan::STATUS_DITOLAK,
            ]);

            return ['ok' => true, 'keputusan' => $keputusan];
        });

        if (! $hasil['ok']) {
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'pesan' => $hasil['pesan']], 422)
                : back()->with('error', $hasil['pesan']);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'keputusan' => $hasil['keputusan'],
                'pesan' => "Verifikasi berhasil disimpan dengan keputusan: {$hasil['keputusan']}.",
                'detail_url' => route('petugas.kunjungan.show', $kunjungan),
            ]);
        }

        return redirect()
            ->route('petugas.kunjungan.show', $kunjungan)
            ->with('sukses', "Verifikasi berhasil disimpan dengan keputusan: {$hasil['keputusan']}.");
    }
}
