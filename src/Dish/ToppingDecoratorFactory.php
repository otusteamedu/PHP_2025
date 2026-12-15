<?php
declare(strict_types=1);

namespace App\Dish;

use App\Ingredient\ToppingEnum;

class ToppingDecoratorFactory implements ToppingDecoratorFactoryInterface
{
    public function decorate(DishInterface $dish, ToppingEnum $topping): DishInterface
    {
        return new ToppingDecorator($dish, $topping);
    }
}
