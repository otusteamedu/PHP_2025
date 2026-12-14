<?php
declare(strict_types=1);

namespace App\Dish;

interface DishInterface
{
    public function getName(): string;

    public function getIngredients(): array;

    public function getPrice(): float;
}
