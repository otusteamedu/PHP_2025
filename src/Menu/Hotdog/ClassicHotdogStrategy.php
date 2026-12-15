<?php
declare(strict_types=1);

namespace App\Menu\Hotdog;

use App\Ingredient\ToppingEnum;

class ClassicHotdogStrategy extends HotdogStrategy
{
    public function getName(): string
    {
        return 'Классический хот-дог';
    }

    public function getRecipe(): array
    {
        return [ToppingEnum::Ketchup, ToppingEnum::Mustard];
    }
}
