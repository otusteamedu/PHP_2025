<?php
declare(strict_types=1);

namespace App\Menu\Sandwich;

use App\Dish\DishInterface;
use App\Cuisine\FastFoodFactoryInterface;
use App\Menu\CookingStrategyInterface;

/**
 * Все позиции меню на основе сэндвича: основа общая, различаются название и рецепт.
 */
abstract class SandwichStrategy implements CookingStrategyInterface
{
    public function makeBase(FastFoodFactoryInterface $factory): DishInterface
    {
        return $factory->makeSandwich();
    }
}
