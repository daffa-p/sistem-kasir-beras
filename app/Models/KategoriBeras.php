<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriBeras extends Model
{
    protected $table = 'kategori_beras';

    protected $primaryKey = 'id_kategori';

    protected $fillable = [
        'nama_kategori',
        'deskripsi',
    ];

    public function beras(): HasMany
    {
        return $this->hasMany(Beras::class, 'id_kategori', 'id_kategori');
    }
}
