<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kelas extends Model
{
    protected $table = 'kelas';

    protected $fillable = [
        'posyandu_id',
        'nama_kelas',
        'kelompok_usia',
        'usia_min_bulan',
        'usia_max_bulan',
        'kapasitas',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'usia_min_bulan' => 'integer',
            'usia_max_bulan' => 'integer',
            'kapasitas' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function posyandu(): BelongsTo
    {
        return $this->belongsTo(Posyandu::class);
    }

    public function balita(): HasMany
    {
        return $this->hasMany(Balita::class);
    }

    public function sesiKelas(): HasMany
    {
        return $this->hasMany(SesiKelas::class);
    }

    public function materi(): BelongsToMany
    {
        return $this->belongsToMany(Materi::class, 'kelas_materi', 'kelas_id', 'materi_id')
            ->withPivot('distributed_at')
            ->withTimestamps();
    }
}
