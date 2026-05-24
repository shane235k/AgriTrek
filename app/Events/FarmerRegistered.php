<?php

namespace App\Events;

use App\Models\Farmer;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class FarmerRegistered implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $farmer;

    public function __construct(Farmer $farmer)
    {
        $this->farmer = $farmer;
    }

    public function broadcastOn(): array
    {
        return [
            new Channel('farmer-registry'),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'id' => $this->farmer->id,
            'name' => $this->farmer->full_name,
            'unique_id' => $this->farmer->unique_farmer_id,
            'status' => $this->farmer->registration_status,
        ];
    }
}
