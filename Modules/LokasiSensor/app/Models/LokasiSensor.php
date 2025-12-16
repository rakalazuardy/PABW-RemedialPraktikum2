<?php

namespace Modules\LokasiSensor\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\LokasiSensor\Database\Factories\LokasiSensorFactory;

class LokasiSensor extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'nama_lokasi',
        'kecamatan',
        'description',
        
    ];

    // protected static function newFactory(): LokasiSensorFactory
    // {
    //     // return LokasiSensorFactory::new();
    // }
}
