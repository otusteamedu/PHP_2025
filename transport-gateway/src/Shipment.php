<?php

declare(strict_types=1);

namespace App\Domain;

use ArrayObject;
use Closure;

final class Shipment
{
    public readonly int $id;
    public string $origin;
    public string $destination;
    public string $cargo;
    public int $weightKg;

    /** @var ArrayObject<int, Stop>|null */
    private ?ArrayObject $stops = null;

    /**
     * @param array{id: int, origin: string, destination: string, cargo: string, weightKg: int} $attributes
     * @param Closure(): ArrayObject<int, Stop> $loadStops
     */
    public function __construct(array $attributes, private readonly Closure $loadStops)
    {
        $this->id = $attributes['id'];
        $this->origin = $attributes['origin'];
        $this->destination = $attributes['destination'];
        $this->cargo = $attributes['cargo'];
        $this->weightKg = $attributes['weightKg'];
    }

    /** @return ArrayObject<int, Stop> */
    public function getStops(): ArrayObject
    {
        return $this->stops ??= ($this->loadStops)();
    }
}
