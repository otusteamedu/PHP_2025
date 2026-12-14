<?php
declare(strict_types=1);

namespace App\Order;

use SplObjectStorage;
use App\Menu\CookingStrategyInterface;

class Order implements OrderInterface
{
    private CookingStatusEnum $status = CookingStatusEnum::Accepted;

    /** @var SplObjectStorage<CookingStatusObserverInterface, null> */
    private SplObjectStorage $observers;

    public function __construct(
        private readonly CookingStrategyInterface $strategy,
        private readonly ToppingCustomization $customization,
    ) {
        $this->observers = new SplObjectStorage();
    }

    public function getStrategy(): CookingStrategyInterface
    {
        return $this->strategy;
    }

    public function getToppings(): array
    {
        return $this->customization->applyTo($this->strategy->getRecipe());
    }

    public function getStatus(): CookingStatusEnum
    {
        return $this->status;
    }

    public function setStatus(CookingStatusEnum $status): void
    {
        $this->status = $status;
        $this->notify();
    }

    public function attach(CookingStatusObserverInterface $observer): void
    {
        $this->observers->attach($observer);
    }

    public function detach(CookingStatusObserverInterface $observer): void
    {
        $this->observers->detach($observer);
    }

    private function notify(): void
    {
        foreach ($this->observers as $observer) {
            $observer->onStatusChanged($this);
        }
    }
}
