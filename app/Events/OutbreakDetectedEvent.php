<?php

namespace App\Events;

use App\Models\OutbreakAlert;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class OutbreakDetectedEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $alert;

    public function __construct(OutbreakAlert $alert)
    {
        $this->alert = $alert;
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('user.' . $this->alert->user_id),
        ];
    }

    public function broadcastAs(): string
    {
        return 'outbreak.detected';
    }

    public function broadcastWith(): array
    {
        return [
            'id' => $this->alert->id,
            'type' => $this->alert->alert_type,
            'message' => $this->alert->alert_message,
            'severity' => $this->alert->severity,
            'time' => $this->alert->created_at->diffForHumans(),
        ];
    }
}
