<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{
    protected $table = 'supplier';

    protected $primaryKey = 'id_supplier';

    protected $fillable = [
        'nama_supplier',
        'alamat',
        'no_telp',
    ];

    public function beras(): HasMany
    {
        return $this->hasMany(Beras::class, 'id_supplier', 'id_supplier');
    }
}
