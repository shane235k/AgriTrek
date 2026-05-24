<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = [
        'user_id', 'type', 'title', 'message',
        'related_type', 'related_id', 'url',
        'read', 'read_at'
    ];

    protected $casts = ['read' => 'boolean'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function markAsRead()
    {
        $this->update(['read' => true, 'read_at' => now()]);
    }

    // Helper: create notification for a user
    public static function notify(
        int $userId,
        string $type,
        string $title,
        string $message,
        array $extra = []
    ): self {
        return self::create([
            'user_id'      => $userId,
            'type'         => $type,
            'title'        => $title,
            'message'      => $message,
            'related_type' => $extra['related_type'] ?? null,
            'related_id'   => $extra['related_id']   ?? null,
            'url'          => $extra['url']           ?? null,
        ]);
    }
}
