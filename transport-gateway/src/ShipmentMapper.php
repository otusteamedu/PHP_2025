<?php

declare(strict_types=1);

namespace App\Storage;

use App\Domain\Shipment;
use ArrayObject;
use PDO;

final class ShipmentMapper
{
    /** @var array<int, Shipment> */
    private array $identityMap = [];

    public function __construct(
        private readonly PDO $connection,
        private readonly StopMapper $stops,
    ) {
    }

    public function find(int $id): ?Shipment
    {
        if (isset($this->identityMap[$id])) {
            return $this->identityMap[$id];
        }

        $statement = $this->connection->prepare('SELECT * FROM shipments WHERE id = :id');
        $statement->execute(['id' => $id]);

        $shipment = $statement->fetch(PDO::FETCH_ASSOC);

        return $shipment ? $this->remember($shipment) : null;
    }

    /** @return ArrayObject<int, Shipment> */
    public function findAll(): ArrayObject
    {
        $statement = $this->connection->query('SELECT * FROM shipments ORDER BY id');

        return new ArrayObject(array_map($this->remember(...), $statement->fetchAll(PDO::FETCH_ASSOC)));
    }

    public function update(Shipment $shipment): void
    {
        $statement = $this->connection->prepare(
            'UPDATE shipments SET origin = :origin, destination = :destination,
             cargo = :cargo, weight_kg = :weight_kg WHERE id = :id',
        );
        $statement->execute([
            'id' => $shipment->id,
            'origin' => $shipment->origin,
            'destination' => $shipment->destination,
            'cargo' => $shipment->cargo,
            'weight_kg' => $shipment->weightKg,
        ]);
    }

    /** @param array{id: int, origin: string, destination: string, cargo: string, weight_kg: int} $shipment */
    private function remember(array $shipment): Shipment
    {
        $id = (int) $shipment['id'];
        if (!isset($this->identityMap[$id])) {
            $this->identityMap[$id] = new Shipment(
                [
                    'id' => $id,
                    'origin' => $shipment['origin'],
                    'destination' => $shipment['destination'],
                    'cargo' => $shipment['cargo'],
                    'weightKg' => (int) $shipment['weight_kg'],
                ],
                fn (): ArrayObject => $this->stops->findByShipment($id),
            );
        }

        return $this->identityMap[$id];
    }
}
