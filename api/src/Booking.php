<?php
declare(strict_types=1);

namespace App;
use DateTimeImmutable;
use InvalidArgumentException;

final class Booking
{
    public function __construct(
        public readonly int $roomId,
        public readonly string $guestName,
        public readonly DateTimeImmutable $checkIn,
        public readonly DateTimeImmutable $checkOut,
        public readonly ?int $id = null
    ){
        if($this->checkIn >= $this->checkOut) throw new InvalidArgumentException("Check-in date must be before check-out date");
        if(trim($this->guestName) === "") throw new InvalidArgumentException(" Guest name required");
    }
        public function nights():int {
            return $this->checkOut->diff($this->checkIn)->days;
        }
    
        public function totalPrice(float $pricePerNight):float {    
            return $this->nights() * $pricePerNight;
        }
        
        // function overlaps(Booking $other): bool
        // {
        //     return $a->roomId === $b->roomId && $a->checkIn < $b->checkOut && $a->checkOut > $b->checkIn;
        // }
}