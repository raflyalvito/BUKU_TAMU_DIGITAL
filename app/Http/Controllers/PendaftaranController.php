<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Tamu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class PendaftaranController extends Controller
{
    public function create(): View
    {
        return view('publik.pendaftaran', [
            'daftarArea' => Kunjungan::daftarArea(),
        ]);
    }

    /**
     * Menampilkan QR statis yang mengarahkan tamu langsung ke formulir.
     * Halaman ini dipakai admin untuk dicetak dan ditempatkan di area penerimaan.
     */
    public function qrPendaftaran(): View
    {
        $urlPendaftaran = route('pendaftaran.create');

        return view('admin.qr-pendaftaran', [
            'urlPendaftaran' => $urlPendaftaran,
            'qrSvg' => QrCode::format('svg')
                ->size(360)
                ->margin(1)
                ->errorCorrection('M')
                ->generate($urlPendaftaran),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'min:2', 'max:120'],
            'instansi' => ['required', 'string', 'min:2', 'max:150'],
            'nomor_identitas' => ['required', 'string', 'min:4', 'max:60', 'regex:/^[A-Za-z0-9\-\s\.]+$/'],
            'nomor_hp' => ['required', 'string', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'tujuan' => ['required', 'string', 'min:3', 'max:255'],
            'area_tujuan' => ['required', Rule::in([
                Kunjungan::AREA_OFFICE,
                Kunjungan::AREA_CAMP,
                Kunjungan::AREA_OPERASIONAL,
            ])],
            'pihak_dituju' => ['required', 'string', 'min:2', 'max:120'],
            'tanggal_kunjungan' => ['required', 'date', 'after_or_equal:today'],
            'persetujuan_data' => ['accepted'],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'nama.min' => 'Nama lengkap minimal 2 karakter.',
            'instansi.required' => 'Asal instansi atau perusahaan wajib diisi.',
            'nomor_identitas.required' => 'Nomor identitas (KTP/SIM/Paspor) wajib diisi.',
            'nomor_identitas.min' => 'Nomor identitas minimal 4 karakter.',
            'nomor_identitas.regex' => 'Format nomor identitas hanya boleh berisi huruf, angka, spasi, titik, atau tanda hubung.',
            'nomor_hp.required' => 'Nomor HP/WhatsApp wajib diisi.',
            'nomor_hp.regex' => 'Format nomor HP tidak valid (gunakan 8–20 digit angka).',
            'tujuan.required' => 'Keperluan atau tujuan kunjungan wajib diisi.',
            'tujuan.min' => 'Tujuan kunjungan minimal 3 karakter.',
            'area_tujuan.required' => 'Area tujuan wajib dipilih.',
            'area_tujuan.in' => 'Area tujuan yang dipilih tidak valid.',
            'pihak_dituju.required' => 'Pihak atau bagian yang dituju wajib diisi.',
            'tanggal_kunjungan.required' => 'Tanggal kunjungan wajib diisi.',
            'tanggal_kunjungan.date' => 'Format tanggal kunjungan tidak valid.',
            'tanggal_kunjungan.after_or_equal' => 'Tanggal kunjungan minimal hari ini.',
            'persetujuan_data.accepted' => 'Anda harus menyetujui pengolahan data pribadi untuk melanjutkan pendaftaran.',
        ]);

        $kunjungan = DB::transaction(function () use ($validated) {
            $tamu = Tamu::create([
                'nama' => trim($validated['nama']),
                'instansi' => trim($validated['instansi']),
                'nomor_identitas' => trim($validated['nomor_identitas']),
                'nomor_hp' => trim($validated['nomor_hp']),
            ]);

            $kunjungan = Kunjungan::create([
                'tamu_id' => $tamu->id,
                'tujuan' => trim($validated['tujuan']),
                'area_tujuan' => $validated['area_tujuan'],
                'pihak_dituju' => trim($validated['pihak_dituju']),
                'tanggal_kunjungan' => $validated['tanggal_kunjungan'],
                'kode_qr' => Kunjungan::generateKodeQr(),
                'status' => Kunjungan::STATUS_TERDAFTAR,
                'persetujuan_data' => true,
                'waktu_dibuat' => now(),
            ]);

            return $kunjungan;
        });

        return redirect()
            ->route('pendaftaran.sukses', $kunjungan->kode_qr)
            ->with('sukses', 'Pendaftaran berhasil! Simpan atau cetak QR Code di bawah ini.');
    }

    public function sukses(string $kodeQr): View
    {
        $kunjungan = Kunjungan::with(['tamu', 'verifikasi.pos'])
            ->where('kode_qr', $kodeQr)
            ->firstOrFail();

        $qrSvg = QrCode::format('svg')
            ->size(240)
            ->margin(1)
            ->errorCorrection('M')
            ->generate($kunjungan->kode_qr);

        return view('publik.sukses', [
            'kunjungan' => $kunjungan,
            'qrSvg' => $qrSvg,
        ]);
    }
}
