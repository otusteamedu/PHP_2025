<?php
declare(strict_types=1);

namespace App\Order;

use App\Ingredient\ToppingEnum;
use App\Menu\CookingStrategyInterface;

interface OrderInterface
{
    public function getStrategy(): CookingStrategyInterface;

    /** @return list<ToppingEnum> */
    public function getToppings(): array;

    public function getStatus(): CookingStatusEnum;

    public function setStatus(CookingStatusEnum $status): void;

    public function attach(CookingStatusObserverInterface $observer): void;

    public function detach(CookingStatusObserverInterface $observer): void;
}
