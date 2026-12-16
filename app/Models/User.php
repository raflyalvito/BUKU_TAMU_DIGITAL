<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $authPasswordName = 'kata_sandi';

    protected $fillable = [
        'nama',
        'username',
        'kata_sandi',
        'peran',
        'pos_id',
        'aktif',
    ];

    protected $hidden = [
        'kata_sandi',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'kata_sandi' => 'hashed',
            'aktif' => 'boolean',
        ];
    }

    public function pos(): BelongsTo
    {
        return $this->belongsTo(Pos::class, 'pos_id');
    }

    public function verifikasi(): HasMany
    {
        return $this->hasMany(Verifikasi::class, 'user_id');
    }

    public function isAdmin(): bool
    {
        return $this->peran === 'admin';
    }

    public function isPetugas(): bool
    {
        return $this->peran === 'petugas';
    }

    public function isPetugasAreaOperasional(): bool
    {
        return $this->isPetugas()
            && $this->pos !== null
            && $this->pos->jenis === 'Area Operasional';
    }

    public function isPetugasMainGate(): bool
    {
        return $this->isPetugas()
            && $this->pos !== null
            && $this->pos->jenis === 'Main Gate';
    }

    public function labelPeran(): string
    {
        if ($this->isAdmin()) {
            return 'Administrator';
        }

        return $this->pos ? 'Petugas · '.$this->pos->nama_pos : 'Petugas';
    }
}
