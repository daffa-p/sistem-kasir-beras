<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $primaryKey = 'id_pembayaran';

    protected $fillable = [
        'id_penjualan',
        'id_metode',
        'jumlah_bayar',
        'uang_kembali',
        'status_pembayaran',
        'tanggal_bayar',
    ];

    protected $casts = [
        'jumlah_bayar' => 'decimal:2',
        'uang_kembali' => 'decimal:2',
        'tanggal_bayar' => 'datetime',
    ];

    public function penjualan(): BelongsTo
    {
        return $this->belongsTo(
            Penjualan::class,
            'id_penjualan',
            'id_penjualan'
        );
    }

    public function metodePembayaran(): BelongsTo
    {
        return $this->belongsTo(
            MetodePembayaran::class,
            'id_metode',
            'id_metode'
        );
    }
}
