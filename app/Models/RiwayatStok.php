<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatStok extends Model
{
    protected $table = 'riwayat_stok';

    protected $primaryKey = 'id_riwayat_stok';

    protected $fillable = [
        'id_beras',
        'id_pengguna',
        'jenis_perubahan',
        'jumlah_kg',
        'stok_sebelum',
        'stok_sesudah',
        'keterangan',
        'tanggal',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_kg' => 'decimal:2',
            'stok_sebelum' => 'decimal:2',
            'stok_sesudah' => 'decimal:2',
            'tanggal' => 'datetime',
        ];
    }

    public function beras(): BelongsTo
    {
        return $this->belongsTo(Beras::class, 'id_beras', 'id_beras');
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }
}
