<?php
declare(strict_types=1);

namespace App\Dish\Burger;

use App\Ingredient\BaseIngredientEnum;
use App\Ingredient\FillingEnum;

class Burger implements BurgerInterface
{
    public function __construct(
      private FillingEnum $filling,
    ) {}
    public function getName(): string
    {
        return "Бургер";
    }

    public function getIngredients(): array
    {
        return [
          BaseIngredientEnum::Bun->value,
          BaseIngredientEnum::Patty->value . ' (' . $this->filling->value . ')',
        ];
    }

    public function getPrice(): float
    {
        return 250.0;
    }
}
