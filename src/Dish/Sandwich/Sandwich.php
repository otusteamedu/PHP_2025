<?php
declare(strict_types=1);

namespace App\Dish\Sandwich;

use App\Ingredient\BaseIngredientEnum;
use App\Ingredient\FillingEnum;

class Sandwich implements SandwichInterface
{
    public function __construct(
      private FillingEnum $filling,
    ) {}
    public function getName(): string
    {
        return "Сэндвич";
    }

    public function getIngredients(): array
    {
        return [
          BaseIngredientEnum::SandwichBread->value,
          BaseIngredientEnum::Patty->value . ' (' . $this->filling->value . ')',
        ];
    }

    public function getPrice(): float
    {
        return 200.0;
    }
}
