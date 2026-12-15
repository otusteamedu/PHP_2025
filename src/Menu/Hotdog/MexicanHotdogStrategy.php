<?php
declare(strict_types=1);

namespace App\Menu\Hotdog;

use App\Ingredient\ToppingEnum;

class MexicanHotdogStrategy extends HotdogStrategy
{
    public function getName(): string
    {
        return 'Мексиканский хот-дог';
    }

    public function getRecipe(): array
    {
        return [ToppingEnum::Jalapeno, ToppingEnum::Tomato, ToppingEnum::Onion, ToppingEnum::Ketchup];
    }
}
