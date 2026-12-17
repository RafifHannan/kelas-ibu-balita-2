<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SesiKelas extends Model
{
    protected $table = 'sesi_kelas';

    protected $fillable = [
        'kelas_id',
        'judul_sesi',
        'tanggal',
        'waktu_mulai',
        'waktu_selesai',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class);
    }

    public function kehadiran(): HasMany
    {
        return $this->hasMany(Kehadiran::class);
    }

    public function nilaiTes(): HasMany
    {
        return $this->hasMany(NilaiTes::class);
    }
}