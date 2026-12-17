<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class IbuWali extends Model
{
    protected $table = 'ibu_wali';

    protected $fillable = [
        'posyandu_id',
        'nik',
        'nama_lengkap',
        'no_hp',
        'alamat',
    ];

    public function user(): HasOne
    {
        return $this->hasOne(User::class);
    }

    public function posyandu(): BelongsTo
    {
        return $this->belongsTo(Posyandu::class);
    }

    public function balita(): HasMany
    {
        return $this->hasMany(Balita::class);
    }
}