<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class FarmTask extends Model
{
    use LogsActivity;

    protected $fillable = [
        'farmer_id', 'title', 'assigned_to', 'due_date', 'status', 'description'
    ];

    protected $casts = [
        'due_date' => 'date',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['farmer_id', 'title', 'assigned_to', 'status'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function farmer()
    {
        return $this->belongsTo(Farmer::class);
    }
}
