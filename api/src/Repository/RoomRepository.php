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

    /** @return Room */
    public function create(string $name, float $pricePerNight): Room
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO rooms (name, price_per_night)
            VALUES (:name, :price_per_night)'
        );
        $statement->execute(['name' => $name, 'price_per_night' => $pricePerNight]);
        $id = $this->pdo->lastInsertId();

        //This statement below would work in a find by id scenario

        // $statement2 = $this->pdo->prepare('SELECT id, name, price_per_night FROM rooms WHERE id = :id');
        // $statement2->execute(['id' => $id]);
        // $row = $statement2->fetch();
        // return new Room($row['id'], $row['name'], $row['price_per_night']);

        return new Room((int)$id, $name, $pricePerNight); 

    }
    
}