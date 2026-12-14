<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StatusPenjualan extends Model
{
    protected $table = 'status_penjualan';

    protected $primaryKey = 'id_status';

    protected $fillable = [
        'nama_status',
    ];

    public function penjualan(): HasMany
    {
        return $this->hasMany(
            Penjualan::class,
            'id_status',
            'id_status'
        );
    }
}
