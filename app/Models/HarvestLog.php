<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class HarvestLog extends Model
{
    use LogsActivity;

    protected $fillable = [
        'land_id', 'crop_name', 'tons_harvested', 'revenue', 'harvest_date'
    ];

    protected $casts = [
        'harvest_date' => 'date',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['land_id', 'crop_name', 'tons_harvested', 'revenue'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function land()
    {
        return $this->belongsTo(Land::class);
    }
}
