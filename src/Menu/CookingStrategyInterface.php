<?php
declare(strict_types=1);

namespace App\Menu;

use App\Dish\DishInterface;
use App\Cuisine\FastFoodFactoryInterface;
use App\Ingredient\ToppingEnum;

interface CookingStrategyInterface
{
    public function getName(): string;

    public function makeBase(FastFoodFactoryInterface $factory): DishInterface;

    /** @return list<ToppingEnum> */
    public function getRecipe(): array;
}
