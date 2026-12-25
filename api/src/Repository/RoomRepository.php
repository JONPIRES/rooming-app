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
            $rooms[] = new Room((int)$row['id'], $row['name'], (float)$row['price_per_night']);
        }
        
        return $rooms;

    }

    public function findById(int $id): ?Room
    {
        $statement = $this->pdo->prepare('SELECT id, name, price_per_night FROM rooms WHERE id = :id');
        $statement->execute(['id' => $id]);
        $row = $statement->fetch();

        if ($row === false) {
            return null;
        }

        return new Room((int)$row['id'], $row['name'], (float)$row['price_per_night']);
    }

    /** @return Room */
    public function create(string $name, float $pricePerNight): Room
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO rooms (name, price_per_night)
            VALUES (:name, :price_per_night)'
        );
        $statement->execute(['name' => $name, 'price_per_night' => $pricePerNight]);
        $id = $this->pdo->lastInsertId();

        return new Room((int)$id, $name, $pricePerNight); 

    }
    
}