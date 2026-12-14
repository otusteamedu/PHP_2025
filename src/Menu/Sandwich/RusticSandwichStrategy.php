<?php
declare(strict_types=1);

namespace App\Menu\Sandwich;

use App\Ingredient\ToppingEnum;

class RusticSandwichStrategy extends SandwichStrategy
{
    public function getName(): string
    {
        return 'Деревенский сэндвич';
    }

    public function getRecipe(): array
    {
        return [ToppingEnum::Cucumber, ToppingEnum::Onion, ToppingEnum::Mustard];
    }
}
