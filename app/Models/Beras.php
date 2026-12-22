<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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

    // Relasi ke kategori
    public function kategori()
    {
        return $this->belongsTo(
            KategoriBeras::class,
            'id_kategori',
            'id_kategori'
        );
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'id_supplier', 'id_supplier');
    }

    public function kategoriBeras(): BelongsTo
    {
        return $this->belongsTo(KategoriBeras::class, 'id_kategori', 'id_kategori');
    }

    public function detailPenjualan(): HasMany
    {
        return $this->hasMany(DetailPenjualan::class, 'id_beras', 'id_beras');
    }

    // Relasi ke riwayat stok
    public function riwayatStok(): HasMany
    {
        return $this->hasMany(RiwayatStok::class, 'id_beras', 'id_beras');
    }
}
