<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kriteria extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function comparisonsAsFirst()
    {
        return $this->hasMany(AhpComparison::class, 'kriteria_1_id');
    }

    public function comparisonsAsSecond()
    {
        return $this->hasMany(AhpComparison::class, 'kriteria_2_id');
    }
}
