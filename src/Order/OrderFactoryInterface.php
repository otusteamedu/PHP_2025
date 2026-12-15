<?php
declare(strict_types=1);

namespace App\Order;

interface OrderFactoryInterface
{
    /**
     * @throws UnknownMenuItemException
     */
    public function create(string $menuCode, ToppingCustomization $customization): OrderInterface;
}
