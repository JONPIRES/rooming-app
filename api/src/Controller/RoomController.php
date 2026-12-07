<?php
declare(strict_types=1);

namespace App\Controller;

use App\Repository\RoomRepository;
use App\Room;
use Exception;
use InvalidArgumentException;

final class RoomController
{
    public function __construct(private readonly RoomRepository $rooms) {}

    public function list(): array
    {
        return $this->rooms->findAll();
    }

    public function create(): Room
    {
        $data = json_decode(file_get_contents('php://input'), true, flags: JSON_THROW_ON_ERROR);
        $name = $data['name'] ?? null;
        $price = $data['pricePerNight'] ?? null;

        if (!is_string($name) || trim($name) === '') {
            throw new InvalidArgumentException('name is required');
        }

        if ( (!is_int($price) && !is_float($price)) || $price <= 0 )  throw new InvalidArgumentException('Price needs to be higher than 0');

            return $this->rooms->create(trim($name), $price);
            
  
    }


}