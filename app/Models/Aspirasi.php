<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aspirasi extends Model
{
    use HasFactory;

    protected $table = 'aspirasis';
    protected $primaryKey = 'id_aspirasi';

    protected $fillable = [
        'id_aspirasi',
        'id_kategori',
        'status',
        'feedback',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function inputAspirasi()
    {
        return $this->hasMany(InputAspirasi::class, 'id_aspirasi');
    }
}