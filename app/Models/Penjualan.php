<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Penjualan extends Model
{
    protected $table = 'penjualan';

    protected $primaryKey = 'id_penjualan';

    protected $fillable = [
        'id_pengguna',
        'id_status',
        'tanggal',
        'total_harga',
    ];

    protected $casts = [
        'tanggal' => 'datetime',
        'total_harga' => 'decimal:2',
    ];

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(
            Pengguna::class,
            'id_pengguna',
            'id_pengguna'
        );
    }

    public function statusPenjualan(): BelongsTo
    {
        return $this->belongsTo(
            StatusPenjualan::class,
            'id_status',
            'id_status'
        );
    }

    public function detailPenjualan(): HasMany
    {
        return $this->hasMany(
            DetailPenjualan::class,
            'id_penjualan',
            'id_penjualan'
        );
    }

    public function pembayaran(): HasOne
    {
        return $this->hasOne(
            Pembayaran::class,
            'id_penjualan',
            'id_penjualan'
        );
    }

    public function struk(): HasMany
    {
        return $this->hasMany(Struk::class, 'id_penjualan', 'id_penjualan');
    }
}
