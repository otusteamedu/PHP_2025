<?php
declare(strict_types=1);

namespace App\Menu\Burger;

use App\Ingredient\ToppingEnum;

class CheeseburgerStrategy extends BurgerStrategy
{
    public function getName(): string
    {
        return 'Чизбургер';
    }

    public function getRecipe(): array
    {
        return [ToppingEnum::Cheese, ToppingEnum::Cucumber, ToppingEnum::Onion, ToppingEnum::Ketchup];
    }
}
