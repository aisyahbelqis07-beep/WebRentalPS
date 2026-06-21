<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rental extends Model
{
    protected $fillable = [
        'customer_id',
        'playstation_id',
        'tanggal_mulai',
        'lama_sewa_hari',
        'tanggal_selesai',
        'harga_per_hari',
        'total_biaya',
        'status_rental'
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function playstation()
    {
        return $this->belongsTo(Playstation::class);
    }

    public function returnPlaystation()
    {
        return $this->hasOne(ReturnPlaystation::class);
    }
}
