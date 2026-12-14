<?php
declare(strict_types=1);

namespace App\Order;

use App\Ingredient\ToppingEnum;

final readonly class ToppingCustomization
{
    /**
     * @param list<ToppingEnum> $added
     * @param list<ToppingEnum> $removed
     */
    private function __construct(
        private array $added = [],
        private array $removed = [],
    ) {}

    public static function none(): self
    {
        return new self();
    }

    public function add(ToppingEnum $topping): self
    {
        return new self([...$this->added, $topping], $this->removed);
    }

    public function remove(ToppingEnum $topping): self
    {
        return new self($this->added, [...$this->removed, $topping]);
    }

    /**
     * @param list<ToppingEnum> $recipe
     * @return list<ToppingEnum>
     */
    public function applyTo(array $recipe): array
    {
        $kept = array_filter(
            $recipe,
            fn (ToppingEnum $topping) => !in_array($topping, $this->removed, true),
        );

        return [...array_values($kept), ...$this->added];
    }
}
