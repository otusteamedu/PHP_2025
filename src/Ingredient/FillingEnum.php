<?php
declare(strict_types=1);

namespace App\Ingredient;

enum FillingEnum: string
{
    case Beef = 'говядина';

    case Pork = 'свинина';

    case Chicken = 'курица';

    case Vegan = 'растительный белок';
}
