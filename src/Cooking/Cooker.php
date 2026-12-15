<?php
declare(strict_types=1);

namespace App\Cooking;

use App\Cuisine\FastFoodFactoryInterface;
use App\Dish\DishInterface;
use App\Dish\ToppingDecoratorFactoryInterface;
use App\Order\OrderInterface;

class Cooker implements CookerInterface
{
    public function __construct(
        private readonly FastFoodFactoryInterface $factory,
        private readonly ToppingDecoratorFactoryInterface $toppingDecoratorFactory,
    ) {}

    public function cook(OrderInterface $order): DishInterface
    {
        $dish = $order->getStrategy()->makeBase($this->factory);

        foreach ($order->getToppings() as $topping) {
            $dish = $this->toppingDecoratorFactory->decorate($dish, $topping);
        }

        return $dish;
    }
}
