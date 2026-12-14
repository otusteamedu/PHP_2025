<?php
declare(strict_types=1);

namespace App\Cooking;

use App\Dish\ToppingDecorator;
use App\Dish\DishInterface;
use App\Cuisine\FastFoodFactoryInterface;
use App\Order\OrderInterface;

class Cooker implements CookerInterface
{
    public function __construct(
        private readonly FastFoodFactoryInterface $factory,
    ){}

    public function cook(OrderInterface $order): DishInterface
    {
        $dish = $order->getStrategy()->makeBase($this->factory);

        foreach ($order->getToppings() as $topping) {
            $dish = new ToppingDecorator($dish, $topping);
        }

        return $dish;
    }
}
