<?php

namespace Modules\LaporanBanjir\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\LaporanBanjir\Database\Factories\LaporanBanjirFactory;

class LaporanBanjir extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'lokasi_sensor_id',
        'ketinggian_air',
        'status_risiko',
        'description',
        'foto',
    ];

    // protected static function newFactory(): LaporanBanjirFactory
    // {
    //     // return LaporanBanjirFactory::new();
    // }
}
