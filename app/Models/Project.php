<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $table = 'project';

    protected $fillable = [
        'judul',
        'slug',
        'gambar',
        'kategori',
        'deskripsi',
        'lokasi',
        'tanggal_project',
        'link_project',
    ];
}
