<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InputAspirasi extends Model
{
    use HasFactory;

    protected $table = 'input_aspirasis';
    protected $primaryKey = 'id_pelaporan';

    protected $fillable = [
        'id_pelaporan',
        'nis',
        'id_kategori',
        'lokasi',
        'ket',
        'status',
        'feedback',
        'gambar',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'nis', 'nis');
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }
}