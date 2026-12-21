<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QcDiameter extends Model
{
    protected $table = 'qc_diameter';

    public const UPDATED_AT = null;

    protected $fillable = [
        'meter_ke',
        'diameter_mm',
        'suhu_nozzle',
        'status_qc',
    ];
}