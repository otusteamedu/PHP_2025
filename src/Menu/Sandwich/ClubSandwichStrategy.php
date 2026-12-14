<?php
declare(strict_types=1);

namespace App\Menu\Sandwich;

use App\Ingredient\ToppingEnum;

class ClubSandwichStrategy extends SandwichStrategy
{
    public function getName(): string
    {
        return 'Клаб-сэндвич';
    }

    public function getRecipe(): array
    {
        return [ToppingEnum::Lettuce, ToppingEnum::Tomato, ToppingEnum::Cheese, ToppingEnum::Mayonnaise];
    }
}
