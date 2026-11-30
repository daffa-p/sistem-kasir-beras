<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Beras extends Model
{
    protected $table = 'beras';

    protected $primaryKey = 'id_beras';

    protected $fillable = [
        'id_supplier',
        'id_kategori',
        'nama_beras',
        'harga_per_kg',
        'stok_kg',
        'foto',
        'status_beras',
    ];

    // Relasi ke kategori
    public function kategori()
    {
        return $this->belongsTo(
            KategoriBeras::class,
            'id_kategori',
            'id_kategori'
        );
    }

    // Relasi ke riwayat stok
    public function riwayatStok()
    {
        return $this->hasMany(
            RiwayatStok::class,
            'id_beras',
            'id_beras'
        );
    }
}
