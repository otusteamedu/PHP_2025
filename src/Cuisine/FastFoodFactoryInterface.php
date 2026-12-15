<?php
declare(strict_types=1);

namespace App\Cuisine;

use App\Dish\Burger\BurgerInterface;
use App\Dish\Hotdog\HotdogInterface;
use App\Dish\Sandwich\SandwichInterface;
use App\Ingredient\ToppingEnum;

interface FastFoodFactoryInterface
{
    public function makeBurger(): BurgerInterface;

    public function makeSandwich(): SandwichInterface;

    public function makeHotdog(): HotdogInterface;

    /**
     * Можно ли класть добавку в блюда этой кухни.
     */
    public function allowsTopping(ToppingEnum $topping): bool;
}
