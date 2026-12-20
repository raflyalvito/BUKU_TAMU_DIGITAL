<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PemindaianController extends Controller
{
    public function index(Request $request): View
    {
        return view('petugas.pindai', [
            'user' => $request->user(),
        ]);
    }

    public function cari(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'kode_qr' => ['required', 'string', 'max:100'],
        ], [
            'kode_qr.required' => 'Kode QR wajib diisi atau dipindai.',
        ]);

        // Token QR selalu dibangkitkan dalam huruf besar. Normalisasi input agar
        // pencarian manual tetap berhasil saat petugas mengetik huruf kecil.
        $kode = strtoupper(trim($validated['kode_qr']));

        $kunjungan = Kunjungan::with([
            'tamu',
            'verifikasiTerakhir.pos',
            'verifikasiTerakhir.user',
            'petugasKeluarOperasional',
            'petugasSelesai',
        ])->where('kode_qr', $kode)->first();

        if (! $kunjungan) {
            $pesan = 'QR Code tidak dikenal atau tidak terdaftar di sistem.';

            if ($request->expectsJson()) {
                return response()->json([
                    'ditemukan' => false,
                    'kondisi' => 'tidak_dikenal',
                    'pesan' => $pesan,
                ], 404);
            }

            return back()
                ->withInput()
                ->with('scan_error', $pesan);
        }

        $user = $request->user();
        $evaluasi = $this->evaluasiKunjungan($kunjungan, $user);

        if ($request->expectsJson()) {
            return response()->json([
                'ditemukan' => true,
                'kondisi' => $evaluasi['kondisi'],
                'pesan' => $evaluasi['pesan'],
                'detail_url' => route('petugas.kunjungan.show', $kunjungan),
                'actions' => $evaluasi['actions'],
                'kunjungan' => [
                    'id' => $kunjungan->id,
                    'kode_qr' => $kunjungan->kode_qr,
                    'status' => $kunjungan->status,
                    'area_tujuan' => $kunjungan->area_tujuan,
                    'tujuan' => $kunjungan->tujuan,
                    'pihak_dituju' => $kunjungan->pihak_dituju,
                    'tanggal_kunjungan' => $kunjungan->tanggal_kunjungan->translatedFormat('d M Y'),
                    'is_kedaluwarsa' => $kunjungan->isKedaluwarsa(),
                    'is_belum_berlaku' => $kunjungan->isBelumBerlaku(),
                    'sudah_keluar_operasional' => $kunjungan->sudahKeluarOperasional(),
                    'waktu_keluar_operasional' => $kunjungan->waktu_keluar_operasional?->format('d/m/Y H:i'),
                    'waktu_selesai' => $kunjungan->waktu_selesai?->format('d/m/Y H:i'),
                    'tamu' => [
                        'nama' => $kunjungan->tamu->nama,
                        'instansi' => $kunjungan->tamu->instansi,
                        'nomor_identitas' => $kunjungan->tamu->nomor_identitas,
                        'nomor_hp' => $kunjungan->tamu->nomor_hp,
                    ],
                ],
            ]);
        }

        return redirect()
            ->route('petugas.kunjungan.show', $kunjungan)
            ->with('scan_kondisi', $evaluasi['kondisi'])
            ->with('scan_pesan', $evaluasi['pesan']);
    }

    private function evaluasiKunjungan(Kunjungan $kunjungan, User $user): array
    {
        $actions = [
            'bisa_verifikasi' => false,
            'bisa_checkout_operasional' => false,
            'bisa_checkout_final' => false,
            'bisa_alihkan_operasional' => false,
            'verifikasi_url' => route('petugas.kunjungan.verifikasi', $kunjungan),
            'checkout_operasional_url' => route('petugas.kunjungan.checkout_operasional', $kunjungan),
            'checkout_final_url' => route('petugas.kunjungan.checkout', $kunjungan),
            'alihkan_operasional_url' => route('petugas.kunjungan.alihkan_operasional', $kunjungan),
        ];

        // Alur untuk Petugas Pos Main Gate
        if ($user->isPetugasMainGate()) {
            if ($kunjungan->status === Kunjungan::STATUS_SELESAI) {
                return [
                    'kondisi' => 'sudah_selesai',
                    'pesan' => "Kunjungan ini sudah berstatus Selesai (Check-out pada {$kunjungan->waktu_selesai?->format('d/m/Y H:i')} WIB).",
                    'actions' => $actions,
                ];
            }

            if ($kunjungan->status === Kunjungan::STATUS_DITOLAK) {
                return [
                    'kondisi' => 'sudah_ditolak',
                    'pesan' => 'Kunjungan ini berstatus Ditolak di Pos Area Operasional dan tidak memerlukan check-out.',
                    'actions' => $actions,
                ];
            }

            if ($kunjungan->isBelumBerlaku()) {
                return [
                    'kondisi' => 'belum_berlaku',
                    'pesan' => "QR Code belum berlaku dan belum dapat di-check-out. Jadwal kunjungan tercatat untuk tanggal {$kunjungan->tanggal_kunjungan->format('d/m/Y')}.",
                    'actions' => $actions,
                ];
            }

            $actions['bisa_checkout_final'] = $kunjungan->bisaCheckOut();
            $catatanLewat = $kunjungan->isKedaluwarsa()
                ? " Catatan: Jadwal kunjungan tercatat pada {$kunjungan->tanggal_kunjungan->format('d/m/Y')} (sudah lewat). Check-out final tetap dapat dilakukan jika tamu baru meninggalkan area."
                : '';

            if ($kunjungan->memerlukanVerifikasiOperasional() && $kunjungan->status === Kunjungan::STATUS_DISETUJUI) {
                if ($kunjungan->sudahKeluarOperasional()) {
                    return [
                        'kondisi' => 'siap_checkout_final',
                        'pesan' => "Tamu sudah keluar dari Area Operasional pada {$kunjungan->waktu_keluar_operasional->format('H:i')} WIB. Siap dilakukan Check-out Final (Selesai) di Main Gate.".$catatanLewat,
                        'actions' => $actions,
                    ];
                }

                return [
                    'kondisi' => 'siap_checkout_final_belum_ops',
                    'pesan' => 'Perhatian: Tamu belum tercatat keluar di Pos Area Operasional. Anda tetap dapat melakukan Check-out Final (Selesai) apabila tamu langsung keluar melalui Main Gate.'.$catatanLewat,
                    'actions' => $actions,
                ];
            }

            if ($kunjungan->memerlukanVerifikasiOperasional() && $kunjungan->status === Kunjungan::STATUS_TERDAFTAR) {
                return [
                    'kondisi' => 'siap_checkout_final',
                    'pesan' => 'Tamu tujuan Area Operasional ini masih berstatus Terdaftar (belum diverifikasi Pos Operasional). Lakukan Check-out Final hanya jika tamu batal masuk dan meninggalkan site.'.$catatanLewat,
                    'actions' => $actions,
                ];
            }

            return [
                'kondisi' => 'siap_checkout_final',
                'pesan' => "Tamu tujuan {$kunjungan->area_tujuan} siap dilakukan Check-out Final (Selesai) di Main Gate.".$catatanLewat,
                'actions' => $actions,
            ];
        }

        // Alur untuk Petugas Pos Area Operasional
        if (! $kunjungan->memerlukanVerifikasiOperasional()) {
            if ($kunjungan->bisaDialihkanKeOperasional()) {
                $actions['bisa_alihkan_operasional'] = true;

                return [
                    'kondisi' => 'bisa_dialihkan_operasional',
                    'pesan' => "Tamu ini awalnya terdaftar untuk tujuan {$kunjungan->area_tujuan}. Jika diarahkan ke Area Operasional, alihkan tujuan kunjungan terlebih dahulu untuk melanjutkan verifikasi.",
                    'actions' => $actions,
                ];
            }

            return [
                'kondisi' => 'bukan_operasional',
                'pesan' => "Tamu ini bertujuan ke {$kunjungan->area_tujuan} dan tidak memerlukan verifikasi maupun check-out di Pos Area Operasional.",
                'actions' => $actions,
            ];
        }

        if ($kunjungan->status === Kunjungan::STATUS_TERDAFTAR) {
            if ($kunjungan->isKedaluwarsa()) {
                return [
                    'kondisi' => 'kedaluwarsa',
                    'pesan' => "QR Code sudah kedaluwarsa. Masa berlaku hanya pada tanggal {$kunjungan->tanggal_kunjungan->format('d/m/Y')}.",
                    'actions' => $actions,
                ];
            }

            if ($kunjungan->isBelumBerlaku()) {
                return [
                    'kondisi' => 'belum_berlaku',
                    'pesan' => "QR Code belum berlaku. Jadwal kunjungan tercatat untuk tanggal {$kunjungan->tanggal_kunjungan->format('d/m/Y')}.",
                    'actions' => $actions,
                ];
            }

            $actions['bisa_verifikasi'] = true;

            return [
                'kondisi' => 'valid',
                'pesan' => 'QR Code valid. Cocokkan data di bawah ini dengan identitas fisik tamu sebelum memilih Setujui atau Tolak.',
                'actions' => $actions,
            ];
        }

        if ($kunjungan->status === Kunjungan::STATUS_DISETUJUI) {
            if (! $kunjungan->sudahKeluarOperasional()) {
                $actions['bisa_checkout_operasional'] = true;

                return [
                    'kondisi' => 'siap_checkout_operasional',
                    'pesan' => 'Tamu telah Disetujui masuk Area Operasional. Tekan Catat Keluar Area Operasional (atau aktifkan mode auto check-out) saat tamu keluar dari zona operasi.',
                    'actions' => $actions,
                ];
            }

            return [
                'kondisi' => 'sudah_keluar_operasional',
                'pesan' => "Tamu sudah tercatat keluar dari Area Operasional pada {$kunjungan->waktu_keluar_operasional->format('d/m/Y H:i')} WIB. Menunggu Check-out Final di Main Gate.",
                'actions' => $actions,
            ];
        }

        $verif = $kunjungan->verifikasiTerakhir;
        $info = $verif
            ? " ({$verif->keputusan} oleh {$verif->user->nama} di {$verif->pos->nama_pos} pada {$verif->waktu->format('d/m/Y H:i')})"
            : '';

        return [
            'kondisi' => 'sudah_diverifikasi',
            'pesan' => "Kunjungan ini sudah berstatus {$kunjungan->status}{$info}.",
            'actions' => $actions,
        ];
    }
}
