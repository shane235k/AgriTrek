<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationPreference extends Model
{
    protected $fillable = [
        'user_id', 'scheme_inapp', 'scheme_email',
        'ndvi_inapp', 'ndvi_email', 'deadline_inapp',
        'deadline_email', 'document_inapp', 'document_email',
        'system_inapp', 'system_email', 'digest_frequency',
        'alert_email', 'quiet_from', 'quiet_to'
    ];

    protected $casts = [
        'scheme_inapp'   => 'boolean',
        'scheme_email'   => 'boolean',
        'ndvi_inapp'     => 'boolean',
        'ndvi_email'     => 'boolean',
        'deadline_inapp' => 'boolean',
        'deadline_email' => 'boolean',
        'document_inapp' => 'boolean',
        'document_email' => 'boolean',
        'system_inapp'   => 'boolean',
        'system_email'   => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
