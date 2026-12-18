<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PpdbInformation extends Model
{
    protected $table = 'ppdb_informations';

    protected $fillable = [
        'title',
        'academic_year',
        'description',
        'registration_opens_at',
        'registration_closes_at',
        'requirements',
        'admission_paths',
        'procedure',
        'registration_url',
        'announcement_url',
        'contact',
        'poster_path',
        'is_published',
    ];

    protected $casts = [
        'registration_opens_at' => 'date',
        'registration_closes_at' => 'date',
        'is_published' => 'boolean',
    ];
}
