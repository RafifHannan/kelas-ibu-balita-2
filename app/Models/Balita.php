<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Balita extends Model
{
    protected $table = 'balita';

    protected $fillable = [
        'ibu_wali_id',
        'posyandu_id',
        'kelas_id',
        'nama_balita',
        'nik',
        'jenis_kelamin',
        'tanggal_lahir',
        'berat_lahir',
        'panjang_lahir',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'berat_lahir' => 'decimal:2',
            'panjang_lahir' => 'decimal:2',
        ];
    }

    public function ibuWali(): BelongsTo
    {
        return $this->belongsTo(IbuWali::class);
    }

    public function posyandu(): BelongsTo
    {
        return $this->belongsTo(Posyandu::class);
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

    public function pengukuran(): HasMany
    {
        return $this->hasMany(Pengukuran::class);
    }
}