<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReturnPlaystation extends Model
{
    protected $fillable = [
        'rental_id',
        'foto_bukti_pengembalian',
        'catatan',
        'tanggal_pengembalian'
    ];

    protected $table = 'return_playstations';

    public function rental()
    {
        return $this->belongsTo(Rental::class);
    }
}
