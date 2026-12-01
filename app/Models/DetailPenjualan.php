<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailPenjualan extends Model
{
    protected $table = 'detail_penjualan';

    protected $primaryKey = 'id_detail';

    protected $fillable = [
        'id_penjualan',
        'id_beras',
        'jumlah_kg',
        'harga_per_kg',
        'subtotal',
    ];

    protected $casts = [
        'jumlah_kg' => 'decimal:2',
        'harga_per_kg' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    public function penjualan(): BelongsTo
    {
        return $this->belongsTo(
            Penjualan::class,
            'id_penjualan',
            'id_penjualan'
        );
    }

    public function beras(): BelongsTo
    {
        return $this->belongsTo(
            Beras::class,
            'id_beras',
            'id_beras'
        );
    }
}
