<?php
declare(strict_types=1);

namespace App\Menu\Burger;

use App\Ingredient\ToppingEnum;

class SpicyBurgerStrategy extends BurgerStrategy
{
    public function getName(): string
    {
        return 'Острый бургер';
    }

    public function getRecipe(): array
    {
        return [ToppingEnum::Jalapeno, ToppingEnum::Cheese, ToppingEnum::Onion, ToppingEnum::Ketchup];
    }
}
