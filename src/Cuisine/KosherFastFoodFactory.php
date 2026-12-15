<?php
declare(strict_types=1);

namespace App\Cuisine;

use App\Dish\Burger\Burger;
use App\Dish\Burger\BurgerInterface;
use App\Dish\Hotdog\Hotdog;
use App\Dish\Hotdog\HotdogInterface;
use App\Dish\Sandwich\Sandwich;
use App\Dish\Sandwich\SandwichInterface;
use App\Ingredient\FillingEnum;
use App\Ingredient\ToppingEnum;

/**
 * Кашерная кухня: без свинины и без молочного, потому что все блюда мясные.
 */
class KosherFastFoodFactory implements FastFoodFactoryInterface
{
    public function makeBurger(): BurgerInterface
    {
        return new Burger(FillingEnum::Beef);
    }

    public function makeSandwich(): SandwichInterface
    {
        return new Sandwich(FillingEnum::Chicken);
    }

    public function makeHotdog(): HotdogInterface
    {
        return new Hotdog(FillingEnum::Beef);
    }

    public function allowsTopping(ToppingEnum $topping): bool
    {
        return !$topping->isDairy();
    }
}
