<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Playstation extends Model
{
    protected $fillable = [
        'kode_ps',
        'nama_unit',
        'tipe_ps',
        'harga_sewa_per_hari',
        'gambar',
        'status'
    ];

    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }
}
