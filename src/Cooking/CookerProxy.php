<?php
declare(strict_types=1);

namespace App\Cooking;

use App\Cuisine\FastFoodFactoryInterface;
use App\Dish\DishInterface;
use App\Ingredient\ToppingEnum;
use App\Order\CookingStatusEnum;
use App\Order\OrderInterface;

class CookerProxy implements CookerInterface
{
    public function __construct(
        private readonly CookerInterface $cooker,
        private readonly QualityChecker $qualityChecker,
        private readonly FastFoodFactoryInterface $cuisine,
    ) {}

    public function cook(OrderInterface $order): DishInterface
    {
        $this->beforeCook($order);

        $dish = $this->cooker->cook($order);

        $this->afterCook($order, $dish);

        return $dish;
    }

    /**
     * @throws OrderRejectedException
     */
    private function beforeCook(OrderInterface $order): void
    {
        $forbidden = array_filter(
            $order->getToppings(),
            fn (ToppingEnum $topping) => !$this->cuisine->allowsTopping($topping),
        );

        if ($forbidden !== []) {
            $order->setStatus(CookingStatusEnum::Rejected);

            throw new OrderRejectedException(sprintf(
                '%s: на этой кухне нельзя %s',
                $order->getStrategy()->getName(),
                implode(', ', array_unique(array_map(fn (ToppingEnum $topping) => $topping->value, $forbidden))),
            ));
        }

        $order->setStatus(CookingStatusEnum::Cooking);
    }

    /**
     * @throws DishUtilizedException
     */
    private function afterCook(OrderInterface $order, DishInterface $dish): void
    {
        if (!$this->qualityChecker->isStandard($dish)) {
            $order->setStatus(CookingStatusEnum::Utilized);

            throw new DishUtilizedException(sprintf(
                '%s развалился и утилизирован',
                $order->getStrategy()->getName(),
            ));
        }

        $order->setStatus(CookingStatusEnum::Ready);
    }
}
