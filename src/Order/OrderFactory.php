<?php
declare(strict_types=1);

namespace App\Order;

use App\Menu\CookingStrategyInterface;

class OrderFactory implements OrderFactoryInterface
{
    /**
     * @param array<string, CookingStrategyInterface> $menu
     * @param iterable<CookingStatusObserverInterface> $observers
     */
    public function __construct(
        private readonly array $menu,
        private readonly iterable $observers,
    ) {}

    public function create(string $menuCode, ToppingCustomization $customization): OrderInterface
    {
        if (!isset($this->menu[$menuCode])) {
            throw new UnknownMenuItemException(sprintf('Позиции «%s» нет в меню', $menuCode));
        }

        $order = new Order($this->menu[$menuCode], $customization);

        foreach ($this->observers as $observer) {
            $order->attach($observer);
        }

        return $order;
    }
}
