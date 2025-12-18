<?php

namespace App\Services;

class MayarService
{
    private MidtransService $midtrans;

    public function __construct(MidtransService $midtrans)
    {
        $this->midtrans = $midtrans;
    }

    public function __call($name, $args)
    {
        return $this->midtrans->{$name}(...$args);
    }
}
