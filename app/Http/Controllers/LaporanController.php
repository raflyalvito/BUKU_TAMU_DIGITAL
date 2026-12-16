<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Pos;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    public function beranda(): View
    {
        $today = today()->toDateString();
        $awalBulan = today()->startOfMonth()->toDateString();

        $statistik = [
            'kunjungan_hari_ini' => Kunjungan::whereDate('tanggal_kunjungan', $today)->count(),
            'kunjungan_bulan_ini' => Kunjungan::whereDate('tanggal_kunjungan', '>=', $awalBulan)->count(),
            'menunggu_hari_ini' => Kunjungan::whereDate('tanggal_kunjungan', $today)
                ->where('area_tujuan', Kunjungan::AREA_OPERASIONAL)
                ->where('status', Kunjungan::STATUS_TERDAFTAR)
                ->count(),
            'disetujui_bulan_ini' => Kunjungan::whereDate('tanggal_kunjungan', '>=', $awalBulan)
                ->where('status', Kunjungan::STATUS_DISETUJUI)
                ->count(),
            'ditolak_bulan_ini' => Kunjungan::whereDate('tanggal_kunjungan', '>=', $awalBulan)
                ->where('status', Kunjungan::STATUS_DITOLAK)
                ->count(),
            'petugas_aktif' => User::where('peran', 'petugas')->where('aktif', true)->count(),
            'pos_aktif' => Pos::where('aktif', true)->count(),
        ];

        $perArea = Kunjungan::whereDate('tanggal_kunjungan', '>=', $awalBulan)
            ->selectRaw('area_tujuan, COUNT(*) as total')
            ->groupBy('area_tujuan')
            ->pluck('total', 'area_tujuan')
            ->toArray();

        $kunjunganTerbaru = Kunjungan::with(['tamu', 'verifikasiTerakhir.pos'])
            ->orderByDesc('waktu_dibuat')
            ->limit(8)
            ->get();

        return view('admin.beranda', [
            'statistik' => $statistik,
            'perArea' => $perArea,
            'kunjunganTerbaru' => $kunjunganTerbaru,
        ]);
    }

    public function index(Request $request): View
    {
        $filters = $this->extractFilters($request);
        $baseQuery = $this->buildLaporanQuery($filters);

        $rekap = [
            'total' => (clone $baseQuery)->count(),
            'terdaftar' => (clone $baseQuery)->where('status', Kunjungan::STATUS_TERDAFTAR)->count(),
            'disetujui' => (clone $baseQuery)->where('status', Kunjungan::STATUS_DISETUJUI)->count(),
            'ditolak' => (clone $baseQuery)->where('status', Kunjungan::STATUS_DITOLAK)->count(),
            'selesai' => (clone $baseQuery)->where('status', Kunjungan::STATUS_SELESAI)->count(),
        ];

        $kunjunganList = $baseQuery
            ->orderByDesc('tanggal_kunjungan')
            ->orderByDesc('waktu_dibuat')
            ->paginate(15)
            ->withQueryString();

        return view('admin.laporan', [
            'kunjunganList' => $kunjunganList,
            'rekap' => $rekap,
            'filters' => $filters,
        ]);
    }

    public function show(Kunjungan $kunjungan): View
    {
        $kunjungan->load([
            'tamu',
            'verifikasi.pos',
            'verifikasi.user',
            'petugasKeluarOperasional',
            'petugasSelesai',
        ]);

        return view('admin.detail-kunjungan', [
            'kunjungan' => $kunjungan,
        ]);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $filters = $this->extractFilters($request);
        $rows = $this->buildLaporanQuery($filters)
            ->orderByDesc('tanggal_kunjungan')
            ->orderByDesc('waktu_dibuat')
            ->get();

        $namaFile = 'laporan-buku-tamu-'.$filters['tanggal_dari'].'-sd-'.$filters['tanggal_sampai'].'.csv';

        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Kode QR',
                'Tanggal Kunjungan',
                'Waktu Daftar',
                'Nama Tamu',
                'Instansi / Perusahaan',
                'Nomor Identitas',
                'Nomor HP',
                'Area Tujuan',
                'Area Awal (Jika Dialihkan)',
                'Pihak yang Dituju',
                'Tujuan Kunjungan',
                'Status',
                'Pos Verifikasi',
                'Petugas Verifikasi',
                'Waktu Verifikasi',
                'Catatan Verifikasi',
                'Waktu Keluar Area Operasional',
                'Waktu Check-out Final',
            ]);

            foreach ($rows as $item) {
                $verif = $item->verifikasiTerakhir;

                fputcsv($handle, [
                    $item->kode_qr,
                    $item->tanggal_kunjungan->format('Y-m-d'),
                    $item->waktu_dibuat?->format('Y-m-d H:i:s'),
                    $item->tamu?->nama ?? '-',
                    $item->tamu?->instansi ?? '-',
                    $item->tamu?->nomor_identitas ?? '-',
                    $item->tamu?->nomor_hp ?? '-',
                    $item->area_tujuan,
                    $item->area_awal ?? '-',
                    $item->pihak_dituju,
                    $item->tujuan,
                    $item->status,
                    $verif?->pos?->nama_pos ?? '-',
                    $verif?->user?->nama ?? '-',
                    $verif?->waktu?->format('Y-m-d H:i:s') ?? '-',
                    $verif?->catatan ?? '-',
                    $item->waktu_keluar_operasional?->format('Y-m-d H:i:s') ?? '-',
                    $item->waktu_selesai?->format('Y-m-d H:i:s') ?? '-',
                ]);
            }

            fclose($handle);
        }, $namaFile, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function extractFilters(Request $request): array
    {
        return [
            'tanggal_dari' => $request->input('tanggal_dari') ?: today()->startOfMonth()->toDateString(),
            'tanggal_sampai' => $request->input('tanggal_sampai') ?: today()->toDateString(),
            'status' => (string) $request->input('status', ''),
            'area_tujuan' => (string) $request->input('area_tujuan', ''),
            'q' => trim((string) $request->input('q', '')),
        ];
    }

    private function buildLaporanQuery(array $filters): Builder
    {
        $query = Kunjungan::with(['tamu', 'verifikasiTerakhir.pos', 'verifikasiTerakhir.user'])
            ->whereDate('tanggal_kunjungan', '>=', $filters['tanggal_dari'])
            ->whereDate('tanggal_kunjungan', '<=', $filters['tanggal_sampai']);

        if ($filters['status'] !== '') {
            $query->where('status', $filters['status']);
        }

        if ($filters['area_tujuan'] !== '') {
            $query->where('area_tujuan', $filters['area_tujuan']);
        }

        if ($filters['q'] !== '') {
            $q = $filters['q'];
            $query->where(function ($sub) use ($q) {
                $sub->where('kode_qr', 'like', "%{$q}%")
                    ->orWhere('pihak_dituju', 'like', "%{$q}%")
                    ->orWhere('tujuan', 'like', "%{$q}%")
                    ->orWhereHas('tamu', function ($qTamu) use ($q) {
                        $qTamu->where('nama', 'like', "%{$q}%")
                            ->orWhere('instansi', 'like', "%{$q}%")
                            ->orWhere('nomor_identitas', 'like', "%{$q}%");
                    });
            });
        }

        return $query;
    }
}
