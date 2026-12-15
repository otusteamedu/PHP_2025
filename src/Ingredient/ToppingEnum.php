<?php
declare(strict_types=1);

namespace App\Ingredient;

enum ToppingEnum: string
{
    case Mustard = 'горчица';

    case Ketchup = 'кетчуп';

    case Mayonnaise = 'майонез';

    case Onion = 'лук';

    case CrispyOnion = 'хрустящий лук';

    case Lettuce = 'салат';

    case Tomato = 'помидор';

    case Cucumber = 'огурчик';

    case Jalapeno = 'халапеньо';

    case Cheese = 'сыр';

    public function getPrice(): float
    {
        return match ($this) {
            self::Mustard, self::Ketchup, self::Mayonnaise => 10.0,
            self::Onion, self::Lettuce, self::Cucumber => 20.0,
            self::CrispyOnion, self::Tomato, self::Jalapeno => 30.0,
            self::Cheese => 40.0,
        };
    }

    public function isSauce(): bool
    {
        return match ($this) {
            self::Mustard, self::Ketchup, self::Mayonnaise => true,
            default => false,
        };
    }

    public function isDairy(): bool
    {
        return $this === self::Cheese;
    }

    public function isAnimalProduct(): bool
    {
        return match ($this) {
            self::Cheese, self::Mayonnaise => true,
            default => false,
        };
    }
}
