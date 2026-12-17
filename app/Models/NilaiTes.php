<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NilaiTes extends Model
{
    protected $table = 'nilai_tes';

    protected $fillable = [
        'sesi_kelas_id',
        'balita_id',
        'nilai_pre_test',
        'nilai_post_test',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'nilai_pre_test' => 'decimal:2',
            'nilai_post_test' => 'decimal:2',
        ];
    }

    public function sesiKelas(): BelongsTo
    {
        return $this->belongsTo(SesiKelas::class);
    }

    public function balita(): BelongsTo
    {
        return $this->belongsTo(Balita::class);
    }
}