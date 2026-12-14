<?php
declare(strict_types=1);

namespace App\Cooking;

use App\Dish\DishInterface;
use App\Ingredient\ToppingEnum;

class QualityChecker
{
    /**
     * Больше пяти добавок блюдо не помещается в стандартную коробку
     * и разваливается при укусе.
     */
    private const MAX_TOPPINGS = 5;

    /**
     * Больше двух порций соуса булка размокает, пока заказ ждёт выдачи.
     */
    private const MAX_SAUCES = 2;

    public function isStandard(DishInterface $dish): bool
    {
        $toppings = $this->extractToppings($dish);

        $sauces = array_filter($toppings, fn (ToppingEnum $topping) => $topping->isSauce());

        return count($toppings) <= self::MAX_TOPPINGS
            && count($sauces) <= self::MAX_SAUCES;
    }

    /**
     * @return list<ToppingEnum>
     */
    private function extractToppings(DishInterface $dish): array
    {
        $toppings = array_map(
            fn (string $ingredient) => ToppingEnum::tryFrom($ingredient),
            $dish->getIngredients(),
        );

        return array_values(array_filter($toppings));
    }
}
