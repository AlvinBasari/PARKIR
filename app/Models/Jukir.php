<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jukir extends Model
{
    protected $guarded = [];

    public function lokasiParkir()
    {
        return $this->belongsTo(LokasiParkir::class, 'lokasi_id');
    }

    public function staf()
    {
        return $this->belongsTo(User::class, 'staf_id');
    }

    public function setorans()
    {
        return $this->hasMany(Setoran::class, 'jukir_id');
    }
}
