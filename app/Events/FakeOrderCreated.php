<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\ShouldBroadcastNow;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow as ShouldBroadcastNowContract;
use Illuminate\Queue\SerializesModels;

class FakeOrderCreated implements ShouldBroadcastNow
{
    use InteractsWithSockets, SerializesModels;

    public $payload;

    /**
     * Create a new event instance.
     * @param array $payload
     */
    public function __construct(array $payload)
    {
        $this->payload = $payload;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return Channel|array
     */
    public function broadcastOn()
    {
        return new Channel('fake-orders');
    }

    public function broadcastWith()
    {
        return $this->payload;
    }
}
