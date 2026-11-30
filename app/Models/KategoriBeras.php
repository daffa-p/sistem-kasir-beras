<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriBeras extends Model
{
    protected $table = 'kategori_beras';

    protected $primaryKey = 'id_kategori';

    protected $fillable = [
        'nama_kategori',
        'deskripsi',
    ];

    // Relasi ke data beras
    public function beras()
    {
        return $this->hasMany(
            Beras::class,
            'id_kategori',
            'id_kategori'
        );
    }
}
