<?php
declare(strict_types=1);

namespace App;

final class Room
{
    public function __construct (
        public readonly int $id, 
        public readonly string $name,
        public readonly float $pricePerNight,
    ){}
}