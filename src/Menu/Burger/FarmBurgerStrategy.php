<?php
declare(strict_types=1);

namespace App\Menu\Burger;

use App\Ingredient\ToppingEnum;

class FarmBurgerStrategy extends BurgerStrategy
{
    public function getName(): string
    {
        return 'Фермерский бургер';
    }

    public function getRecipe(): array
    {
        return [ToppingEnum::Lettuce, ToppingEnum::Tomato, ToppingEnum::Cheese, ToppingEnum::Mayonnaise];
    }
}
