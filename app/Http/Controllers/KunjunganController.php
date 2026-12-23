<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class KunjunganController extends Controller
{
    public function beranda(Request $request): View
    {
        $today = today()->toDateString();

        $ringkasan = [
            'total_hari_ini' => Kunjungan::whereDate('tanggal_kunjungan', $today)->count(),
            'menunggu_verifikasi' => Kunjungan::whereDate('tanggal_kunjungan', $today)
                ->where('area_tujuan', Kunjungan::AREA_OPERASIONAL)
                ->where('status', Kunjungan::STATUS_TERDAFTAR)
                ->count(),
            'disetujui_hari_ini' => Kunjungan::whereDate('tanggal_kunjungan', $today)
                ->where('status', Kunjungan::STATUS_DISETUJUI)
                ->count(),
            'ditolak_hari_ini' => Kunjungan::whereDate('tanggal_kunjungan', $today)
                ->where('status', Kunjungan::STATUS_DITOLAK)
                ->count(),
            'selesai_hari_ini' => Kunjungan::whereDate('tanggal_kunjungan', $today)
                ->where('status', Kunjungan::STATUS_SELESAI)
                ->count(),
        ];

        $kunjunganTerbaru = Kunjungan::with(['tamu', 'verifikasiTerakhir.pos'])
            ->whereDate('tanggal_kunjungan', $today)
            ->orderByDesc('waktu_dibuat')
            ->limit(8)
            ->get();

        return view('petugas.beranda', [
            'user' => $request->user(),
            'ringkasan' => $ringkasan,
            'kunjunganTerbaru' => $kunjunganTerbaru,
        ]);
    }

    public function index(Request $request): View
    {
        $status = $request->input('status', '');
        $area = $request->input('area_tujuan', '');
        $kataKunci = trim((string) $request->input('q', ''));

        $query = Kunjungan::with(['tamu', 'verifikasiTerakhir.pos'])
            ->whereDate('tanggal_kunjungan', today()->toDateString())
            ->orderByDesc('waktu_dibuat');

        if ($status !== '') {
            $query->where('status', $status);
        }

        if ($area !== '') {
            $query->where('area_tujuan', $area);
        }

        if ($kataKunci !== '') {
            $query->where(function ($sub) use ($kataKunci) {
                $sub->where('kode_qr', 'like', "%{$kataKunci}%")
                    ->orWhere('pihak_dituju', 'like', "%{$kataKunci}%")
                    ->orWhere('tujuan', 'like', "%{$kataKunci}%")
                    ->orWhereHas('tamu', function ($qTamu) use ($kataKunci) {
                        $qTamu->where('nama', 'like', "%{$kataKunci}%")
                            ->orWhere('instansi', 'like', "%{$kataKunci}%")
                            ->orWhere('nomor_identitas', 'like', "%{$kataKunci}%")
                            ->orWhere('nomor_hp', 'like', "%{$kataKunci}%");
                    });
            });
        }

        return view('petugas.tamu', [
            'kunjunganList' => $query->paginate(12)->withQueryString(),
            'filters' => [
                'status' => $status,
                'area_tujuan' => $area,
                'q' => $kataKunci,
            ],
        ]);
    }

    public function riwayat(Request $request): View
    {
        $filtersTervalidasi = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'tanggal_dari' => ['nullable', 'date_format:Y-m-d'],
            'tanggal_sampai' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:tanggal_dari'],
            'status' => ['nullable', Rule::in([
                Kunjungan::STATUS_TERDAFTAR,
                Kunjungan::STATUS_DISETUJUI,
                Kunjungan::STATUS_DITOLAK,
                Kunjungan::STATUS_SELESAI,
            ])],
            'area_tujuan' => ['nullable', Rule::in([
                Kunjungan::AREA_OFFICE,
                Kunjungan::AREA_CAMP,
                Kunjungan::AREA_OPERASIONAL,
            ])],
        ]);

        $kataKunci = trim((string) ($filtersTervalidasi['q'] ?? ''));
        $status = (string) ($filtersTervalidasi['status'] ?? '');
        $area = (string) ($filtersTervalidasi['area_tujuan'] ?? '');
        $tanggalDari = (string) ($filtersTervalidasi['tanggal_dari'] ?? '');
        $tanggalSampai = (string) ($filtersTervalidasi['tanggal_sampai'] ?? '');

        $query = Kunjungan::with(['tamu', 'verifikasi.pos', 'verifikasi.user'])
            ->orderByDesc('tanggal_kunjungan')
            ->orderByDesc('waktu_dibuat');

        if ($tanggalDari !== '') {
            $query->whereDate('tanggal_kunjungan', '>=', $tanggalDari);
        }

        if ($tanggalSampai !== '') {
            $query->whereDate('tanggal_kunjungan', '<=', $tanggalSampai);
        }

        if ($status !== '') {
            $query->where('status', $status);
        }

        if ($area !== '') {
            $query->where('area_tujuan', $area);
        }

        if ($kataKunci !== '') {
            $query->where(function ($sub) use ($kataKunci) {
                $sub->where('kode_qr', 'like', "%{$kataKunci}%")
                    ->orWhere('pihak_dituju', 'like', "%{$kataKunci}%")
                    ->orWhereHas('tamu', function ($qTamu) use ($kataKunci) {
                        $qTamu->where('nama', 'like', "%{$kataKunci}%")
                            ->orWhere('instansi', 'like', "%{$kataKunci}%")
                            ->orWhere('nomor_identitas', 'like', "%{$kataKunci}%");
                    });
            });
        }

        return view('petugas.riwayat', [
            'riwayatList' => $query->paginate(15)->withQueryString(),
            'filters' => [
                'q' => $kataKunci,
                'status' => $status,
                'area_tujuan' => $area,
                'tanggal_dari' => $tanggalDari,
                'tanggal_sampai' => $tanggalSampai,
            ],
        ]);
    }

    public function show(Request $request, Kunjungan $kunjungan): View
    {
        $kunjungan->load([
            'tamu',
            'verifikasi.pos',
            'verifikasi.user',
            'petugasKeluarOperasional',
            'petugasSelesai',
        ]);

        $qrSvg = QrCode::format('svg')
            ->size(160)
            ->margin(1)
            ->errorCorrection('M')
            ->generate($kunjungan->kode_qr);

        return view('petugas.detail', [
            'kunjungan' => $kunjungan,
            'qrSvg' => $qrSvg,
            'user' => $request->user(),
        ]);
    }

    public function checkoutOperasional(Request $request, Kunjungan $kunjungan): JsonResponse|RedirectResponse
    {
        if (! $kunjungan->bisaKeluarOperasional()) {
            $pesan = $kunjungan->sudahKeluarOperasional()
                ? 'Tamu sudah tercatat keluar dari Area Operasional sebelumnya.'
                : 'Keluar Area Operasional hanya dapat dicatat untuk kunjungan Area Operasional yang berstatus Disetujui.';

            return $request->expectsJson()
                ? response()->json(['ok' => false, 'pesan' => $pesan], 422)
                : back()->with('error', $pesan);
        }

        $user = $request->user();

        $kunjungan->update([
            'waktu_keluar_operasional' => now(),
            'petugas_keluar_operasional_id' => $user->id,
        ]);

        $pesanSukses = 'Tamu tercatat keluar dari Area Operasional. Check-out final dilakukan saat melewati Main Gate.';

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'pesan' => $pesanSukses,
                'status' => $kunjungan->status,
                'waktu_keluar_operasional' => $kunjungan->waktu_keluar_operasional?->format('d/m/Y H:i'),
                'detail_url' => route('petugas.kunjungan.show', $kunjungan),
            ]);
        }

        return back()->with('sukses', $pesanSukses);
    }

    public function checkout(Request $request, Kunjungan $kunjungan): JsonResponse|RedirectResponse
    {
        $user = $request->user();

        if (! $user->isPetugasMainGate()) {
            abort(403, 'Check-out final (Selesai) hanya dilakukan oleh Petugas Pos Main Gate.');
        }

        if ($kunjungan->isBelumBerlaku()) {
            $pesan = "Check-out belum dapat dilakukan karena tanggal kunjungan belum tiba ({$kunjungan->tanggal_kunjungan->format('d/m/Y')}).";

            return $request->expectsJson()
                ? response()->json(['ok' => false, 'pesan' => $pesan], 422)
                : back()->with('error', $pesan);
        }

        if (! $kunjungan->bisaCheckOut()) {
            $pesan = 'Kunjungan ini tidak dapat ditandai selesai karena berstatus '.$kunjungan->status.'.';

            return $request->expectsJson()
                ? response()->json(['ok' => false, 'pesan' => $pesan], 422)
                : back()->with('error', $pesan);
        }

        $belumKeluarOps = $kunjungan->memerlukanVerifikasiOperasional()
            && $kunjungan->status === Kunjungan::STATUS_DISETUJUI
            && ! $kunjungan->sudahKeluarOperasional();

        $waktuSelesai = now();

        $dataUpdate = [
            'status' => Kunjungan::STATUS_SELESAI,
            'waktu_selesai' => $waktuSelesai,
            'petugas_selesai_id' => $user->id,
        ];

        if ($belumKeluarOps) {
            $dataUpdate['waktu_keluar_operasional'] = $waktuSelesai;
        }

        $kunjungan->update($dataUpdate);

        $pesanSukses = $belumKeluarOps
            ? 'Check-out final berhasil (status Selesai). Waktu keluar Area Operasional otomatis disesuaikan dengan waktu check-out Main Gate.'
            : 'Check-out final berhasil. Tamu telah meninggalkan area (status Selesai).';

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'pesan' => $pesanSukses,
                'status' => $kunjungan->status,
                'waktu_selesai' => $kunjungan->waktu_selesai?->format('d/m/Y H:i'),
                'detail_url' => route('petugas.kunjungan.show', $kunjungan),
            ]);
        }

        return back()->with('sukses', $pesanSukses);
    }

    public function alihkanKeOperasional(Request $request, Kunjungan $kunjungan): JsonResponse|RedirectResponse
    {
        if (! $kunjungan->bisaDialihkanKeOperasional()) {
            $pesan = 'Kunjungan ini tidak dapat dialihkan ke Area Operasional (pastikan status masih Terdaftar, tujuan awal Office/Camp, dan berlaku hari ini).';

            return $request->expectsJson()
                ? response()->json(['ok' => false, 'pesan' => $pesan], 422)
                : back()->with('error', $pesan);
        }

        $validated = $request->validate([
            'catatan_pengalihan' => ['nullable', 'string', 'max:255'],
        ]);

        $areaAwal = $kunjungan->area_tujuan;
        $catatan = isset($validated['catatan_pengalihan']) ? trim((string) $validated['catatan_pengalihan']) : null;

        $kunjungan->update([
            'area_awal' => $kunjungan->area_awal ?? $areaAwal,
            'area_tujuan' => Kunjungan::AREA_OPERASIONAL,
            'catatan_pengalihan' => $catatan !== '' ? $catatan : null,
        ]);

        $pesanSukses = "Area tujuan berhasil dialihkan dari {$areaAwal} ke Area Operasional. Silakan lanjutkan verifikasi.";

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'pesan' => $pesanSukses,
                'detail_url' => route('petugas.kunjungan.show', $kunjungan),
            ]);
        }

        return redirect()
            ->route('petugas.kunjungan.show', $kunjungan)
            ->with('sukses', $pesanSukses);
    }
}
