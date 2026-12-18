<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Galeri extends Model
{
    protected $table = 'galeri';

    protected $fillable = [
        'judul',
        'slug',
        'deskripsi',
        'narasumber',
        'tanggal',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function detailGaleri(): HasMany
    {
        return $this->hasMany(DetailGaleri::class, 'galeri_id');
    }
}
