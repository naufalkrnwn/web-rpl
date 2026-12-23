<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Siswa extends Model
{
    //
    use HasFactory;

    protected $table = 'siswas';

    protected $fillable = [
        'nama',
        'jenis_kelamin',
        'tanggal_lahir',
        'kelas',
        'sekolah_asal',
        'alamat',
        'guru_id',
    ];

    public function guru(): BelongsTo
    {
        return $this->belongsTo(Guru::class);
    }
}
