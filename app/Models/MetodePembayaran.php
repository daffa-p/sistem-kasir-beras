<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MetodePembayaran extends Model
{
    protected $table = 'metode_pembayaran';

    protected $primaryKey = 'id_metode';

    protected $fillable = [
        'nama_metode',
    ];

    public function pembayaran(): HasMany
    {
        return $this->hasMany(
            Pembayaran::class,
            'id_metode',
            'id_metode'
        );
    }
}
