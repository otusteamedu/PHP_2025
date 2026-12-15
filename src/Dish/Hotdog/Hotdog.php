<?php
declare(strict_types=1);

namespace App\Dish\Hotdog;

use App\Ingredient\BaseIngredientEnum;
use App\Ingredient\FillingEnum;

class Hotdog implements HotdogInterface
{
    public function __construct(
      private FillingEnum $filling,
    ) {}
    public function getName(): string
    {
        return "Хот-дог";
    }

    public function getIngredients(): array
    {
        return [
          BaseIngredientEnum::Bun->value,
          BaseIngredientEnum::Sausage->value . ' (' . $this->filling->value . ')',
        ];
    }

    public function getPrice(): float
    {
        return 180.0;
    }
}
