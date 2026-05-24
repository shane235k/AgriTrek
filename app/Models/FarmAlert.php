<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmAlert extends Model
{
    protected $fillable = [
        'land_id', 'type', 'severity', 'message', 'latitude', 'longitude', 'is_resolved'
    ];

    protected $casts = [
        'is_resolved' => 'boolean',
    ];

    public function land()
    {
        return $this->belongsTo(Land::class);
    }
}
