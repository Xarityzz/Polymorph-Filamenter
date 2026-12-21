<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SensorLog extends Model
{
    protected $table = 'sensor_log';

    public const UPDATED_AT = null;

    protected $fillable = [
        'suhu_1',
        'suhu_2',
        'volt',
        'ampere',
        'watt',
        'wh_siklus',
        'kwh_total',
    ];
}