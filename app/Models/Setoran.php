<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setoran extends Model
{
    protected $guarded = [];

    public function jukir()
    {
        return $this->belongsTo(Jukir::class, 'jukir_id');
    }

    public function lokasiParkir()
    {
        return $this->belongsTo(LokasiParkir::class, 'lokasi_id');
    }

    public function staf()
    {
        return $this->belongsTo(User::class, 'staf_id');
    }
}
