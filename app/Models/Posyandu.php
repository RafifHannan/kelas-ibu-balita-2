<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Posyandu extends Model
{
    protected $table = 'posyandu';

    protected $fillable = [
        'kode_posyandu',
        'nama_posyandu',
        'alamat',
        'desa_kelurahan',
        'no_telepon',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function ibuWali(): HasMany
    {
        return $this->hasMany(IbuWali::class);
    }

    public function kelas(): HasMany
    {
        return $this->hasMany(Kelas::class);
    }

    public function balita(): HasMany
    {
        return $this->hasMany(Balita::class);
    }

    public function laporanKelas(): HasMany
    {
        return $this->hasMany(LaporanKelas::class);
    }
}