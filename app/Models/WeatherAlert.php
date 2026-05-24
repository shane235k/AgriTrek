<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeatherAlert extends Model
{
    protected $fillable = [
        'alert_type', 'severity', 'district', 'alert_message',
        'alert_status', 'metadata', 'resolved_at',
    ];

    protected $casts = [
        'metadata' => 'array',
        'resolved_at' => 'datetime',
    ];

    public function scopeActive($query)
    {
        return $query->where('alert_status', 'active');
    }

    public function resolve(): void
    {
        $this->update([
            'alert_status' => 'resolved',
            'resolved_at' => now(),
        ]);
    }
}
