<?php
declare(strict_types=1);

namespace App\Cooking;

use App\Dish\DishInterface;
use App\Order\OrderInterface;

interface CookerInterface
{
    public function cook(OrderInterface $order): DishInterface;
}
