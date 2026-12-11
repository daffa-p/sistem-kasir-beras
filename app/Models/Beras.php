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

    protected $casts = [
        'harga_per_kg' => 'decimal:2',
        'stok_kg' => 'decimal:2',
    ];
}
