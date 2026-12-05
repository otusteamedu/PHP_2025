<?php

declare(strict_types=1);

namespace App\Domain;

final readonly class Stop
{
    public function __construct(public string $city, public int $position)
    {
    }
}
