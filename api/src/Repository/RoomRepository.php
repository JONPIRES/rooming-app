<?php
declare(strict_types=1);

namespace App\Repository;

use App\Room;
use PDO;

final class RoomRepository
{
    public function __construct(private readonly PDO $pdo) {}

    /** @return Room[] */
    public function findAll(): array
    {
        $rows = $this->pdo->query('SELECT id, name, price_per_night FROM rooms ORDER BY id')->fetchAll();
        $rooms = [];

        foreach ($rows as $row) {
            $rooms[] = new Room($row['id'], $row['name'], $row['price_per_night']);
        }
        
        return $rooms;

    }
}