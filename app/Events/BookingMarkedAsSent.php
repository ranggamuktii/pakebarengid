<?php

namespace App\Events;

use App\Models\ProductSubscription;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class BookingMarkedAsSent
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public ProductSubscription $subscription;

    /**
     * Create a new event instance.
     */
    public function __construct(ProductSubscription $subscription)
    {
        $this->subscription = $subscription;
    }
}
