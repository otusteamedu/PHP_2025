<?php
declare(strict_types=1);

namespace App\Notification;

use App\Order\CookingStatusObserverInterface;
use App\Order\OrderInterface;

class ClientNotifier implements CookingStatusObserverInterface
{
    public function onStatusChanged(OrderInterface $order): void
    {
        echo sprintf("[Клиенту] %s: %s\n",
            $order->getStrategy()->getName(),
            $order->getStatus()->value
        );
    }
}
