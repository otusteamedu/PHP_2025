<?php
declare(strict_types=1);

namespace App\Ingredient;

enum BaseIngredientEnum: string
{
    case Bun = 'булочка';

    case Patty = 'котлета';

    case Sausage = 'сосиска';

    case SandwichBread = 'хлеб для сендвича';
}
