<?php
declare(strict_types=1);

namespace App\Menu\Hotdog;

use App\Dish\DishInterface;
use App\Cuisine\FastFoodFactoryInterface;
use App\Menu\CookingStrategyInterface;

/**
 * Все позиции меню на основе хот-дога: основа общая, различаются название и рецепт.
 */
abstract class HotdogStrategy implements CookingStrategyInterface
{
    public function makeBase(FastFoodFactoryInterface $factory): DishInterface
    {
        return $factory->makeHotdog();
    }
}
