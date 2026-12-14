<?php
declare(strict_types=1);

namespace App\Menu\Sandwich;

use App\Ingredient\ToppingEnum;

class SpicySandwichStrategy extends SandwichStrategy
{
    public function getName(): string
    {
        return 'Острый сэндвич';
    }

    public function getRecipe(): array
    {
        return [ToppingEnum::Jalapeno, ToppingEnum::Cheese, ToppingEnum::Tomato, ToppingEnum::Ketchup];
    }
}
