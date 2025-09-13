<?php


namespace App\Events;


use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;


class PaymentPaid
{
    use Dispatchable, InteractsWithSockets;


    public function __construct(public int $paymentId, public int $productSubscriptionId) {}
}
