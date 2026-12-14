<?php
declare(strict_types=1);

namespace App\Order;

interface CookingStatusObserverInterface
{
    public function onStatusChanged(OrderInterface $order): void;
}
