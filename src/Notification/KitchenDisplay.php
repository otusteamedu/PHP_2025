<?php
declare(strict_types=1);

namespace App\Notification;

use App\Order\CookingStatusObserverInterface;
use App\Order\OrderInterface;

class KitchenDisplay implements CookingStatusObserverInterface
{
    public function onStatusChanged(OrderInterface $order): void
    {
        echo sprintf("[Кухня] %s: %s\n",
            $order->getStrategy()->getName(),
            $order->getStatus()->value
        );
    }
}
