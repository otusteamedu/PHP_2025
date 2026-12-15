<?php
declare(strict_types=1);

namespace App\Menu\Burger;

use App\Ingredient\ToppingEnum;

class HamburgerStrategy extends BurgerStrategy
{
    public function getName(): string
    {
        return 'Гамбургер';
    }

    public function getRecipe(): array
    {
        return [ToppingEnum::Cucumber, ToppingEnum::Onion, ToppingEnum::Ketchup, ToppingEnum::Mustard];
    }
}
