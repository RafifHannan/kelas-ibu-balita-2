<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Materi extends Model
{
    protected $table = 'materi';

    protected $fillable = [
        'created_by',
        'judul',
        'kategori',
        'kelompok_usia',
        'tipe_materi',
        'konten_teks',
        'file_path',
        'url_eksternal',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function kelas(): BelongsToMany
    {
        return $this->belongsToMany(Kelas::class, 'kelas_materi')
            ->withTimestamps();
    }
}