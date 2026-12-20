<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Kunjungan extends Model
{
    use HasFactory;

    protected $table = 'kunjungan';

    public const AREA_OFFICE = 'Office';
    public const AREA_CAMP = 'Camp';
    public const AREA_OPERASIONAL = 'Area Operasional';

    public const STATUS_TERDAFTAR = 'Terdaftar';
    public const STATUS_DISETUJUI = 'Disetujui';
    public const STATUS_DITOLAK = 'Ditolak';
    public const STATUS_SELESAI = 'Selesai';

    protected $fillable = [
        'tamu_id',
        'tujuan',
        'area_tujuan',
        'area_awal',
        'catatan_pengalihan',
        'pihak_dituju',
        'tanggal_kunjungan',
        'kode_qr',
        'status',
        'persetujuan_data',
        'waktu_dibuat',
        'waktu_keluar_operasional',
        'petugas_keluar_operasional_id',
        'waktu_selesai',
        'petugas_selesai_id',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kunjungan' => 'date',
            'persetujuan_data' => 'boolean',
            'waktu_dibuat' => 'datetime',
            'waktu_keluar_operasional' => 'datetime',
            'waktu_selesai' => 'datetime',
        ];
    }

    public static function daftarArea(): array
    {
        return [
            self::AREA_OFFICE => 'Office (Kantor)',
            self::AREA_CAMP => 'Camp (Akomodasi)',
            self::AREA_OPERASIONAL => 'Area Operasional (Perlu Verifikasi Pos)',
        ];
    }

    public static function generateKodeQr(): string
    {
        do {
            $token = 'PCJL-'.strtoupper(Str::random(16));
        } while (self::where('kode_qr', $token)->exists());

        return $token;
    }

    public function tamu(): BelongsTo
    {
        return $this->belongsTo(Tamu::class, 'tamu_id');
    }

    public function verifikasi(): HasMany
    {
        return $this->hasMany(Verifikasi::class, 'kunjungan_id')->orderByDesc('waktu');
    }

    public function verifikasiTerakhir(): HasOne
    {
        return $this->hasOne(Verifikasi::class, 'kunjungan_id')->latestOfMany('waktu');
    }

    public function petugasKeluarOperasional(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_keluar_operasional_id');
    }

    public function petugasSelesai(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_selesai_id');
    }

    public function memerlukanVerifikasiOperasional(): bool
    {
        return $this->area_tujuan === self::AREA_OPERASIONAL;
    }

    public function isBerlakuHariIni(): bool
    {
        return $this->tanggal_kunjungan->toDateString() === now()->toDateString();
    }

    public function isKedaluwarsa(): bool
    {
        return $this->tanggal_kunjungan->toDateString() < now()->toDateString();
    }

    public function isBelumBerlaku(): bool
    {
        return $this->tanggal_kunjungan->toDateString() > now()->toDateString();
    }

    public function sudahDiverifikasi(): bool
    {
        return in_array($this->status, [
            self::STATUS_DISETUJUI,
            self::STATUS_DITOLAK,
            self::STATUS_SELESAI,
        ], true) || $this->verifikasi()->exists();
    }

    public function bisaDiverifikasi(): bool
    {
        return $this->memerlukanVerifikasiOperasional()
            && $this->status === self::STATUS_TERDAFTAR
            && $this->isBerlakuHariIni();
    }

    public function sudahKeluarOperasional(): bool
    {
        return $this->waktu_keluar_operasional !== null;
    }

    public function bisaKeluarOperasional(): bool
    {
        return $this->memerlukanVerifikasiOperasional()
            && $this->status === self::STATUS_DISETUJUI
            && ! $this->sudahKeluarOperasional();
    }

    public function bisaCheckOut(): bool
    {
        return in_array($this->status, [
            self::STATUS_TERDAFTAR,
            self::STATUS_DISETUJUI,
        ], true) && ! $this->isBelumBerlaku();
    }

    public function bisaDialihkanKeOperasional(): bool
    {
        return ! $this->memerlukanVerifikasiOperasional()
            && $this->status === self::STATUS_TERDAFTAR
            && $this->isBerlakuHariIni();
    }
}
