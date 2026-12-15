<?php
declare(strict_types=1);

namespace App\Dish;

use App\Ingredient\ToppingEnum;

interface ToppingDecoratorFactoryInterface
{
    public function decorate(DishInterface $dish, ToppingEnum $topping): DishInterface;
}
