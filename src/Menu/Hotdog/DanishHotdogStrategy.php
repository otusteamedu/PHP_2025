<?php
declare(strict_types=1);

namespace App\Menu\Hotdog;

use App\Ingredient\ToppingEnum;

class DanishHotdogStrategy extends HotdogStrategy
{
    public function getName(): string
    {
        return 'Датский хот-дог';
    }

    public function getRecipe(): array
    {
        return [ToppingEnum::CrispyOnion, ToppingEnum::Cucumber, ToppingEnum::Ketchup, ToppingEnum::Mustard];
    }
}
