<?php

declare(strict_types=1);

namespace App\Storage;

use App\Domain\Stop;
use ArrayObject;
use PDO;

final class StopMapper
{
    public function __construct(private readonly PDO $connection)
    {
    }

    /** @return ArrayObject<int, Stop> */
    public function findByShipment(int $shipmentId): ArrayObject
    {
        $statement = $this->connection->prepare(
            'SELECT * FROM shipment_stops WHERE shipment_id = :shipment_id ORDER BY position',
        );
        $statement->execute(['shipment_id' => $shipmentId]);

        return new ArrayObject(array_map(
            static fn (array $row): Stop => new Stop($row['city'], (int) $row['position']),
            $statement->fetchAll(PDO::FETCH_ASSOC),
        ));
    }
}
