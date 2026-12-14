<?php
declare(strict_types=1);

namespace App\Menu\Burger;

use App\Dish\DishInterface;
use App\Cuisine\FastFoodFactoryInterface;
use App\Menu\CookingStrategyInterface;

/**
 * Все позиции меню на основе бургера: основа общая, различаются название и рецепт.
 */
abstract class BurgerStrategy implements CookingStrategyInterface
{
    public function makeBase(FastFoodFactoryInterface $factory): DishInterface
    {
        return $factory->makeBurger();
    }
}
