<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LokasiParkir extends Model
{
    protected $guarded = [];

    public function jukirs()
    {
        return $this->hasMany(Jukir::class, 'lokasi_id');
    }

    public function setorans()
    {
        return $this->hasMany(Setoran::class, 'lokasi_id');
    }
}
