<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FasilitasPublik extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'radius_buffer_meter' => 'integer',
    ];

    public function lokasiParkirs()
    {
        return $this->hasMany(LokasiParkir::class, 'fasilitas_terdekat_id');
    }
}
