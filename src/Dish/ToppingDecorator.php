<?php
declare(strict_types=1);

namespace App\Dish;

use App\Ingredient\ToppingEnum;

class ToppingDecorator implements DishInterface
{
    public function __construct(
        private DishInterface $dish,
        private ToppingEnum $topping,
    ) {}

    public function getName(): string
    {
        return $this->dish->getName();
    }

    public function getIngredients(): array
    {
        return [...$this->dish->getIngredients(), $this->topping->value];
    }

    public function getPrice(): float
    {
        return $this->dish->getPrice() + $this->topping->getPrice();
    }
}
