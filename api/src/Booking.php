<?php
declare(strict_types=1);

namespace App;
use DateTimeImmutable;
use InvalidArgumentException;
use JsonSerializable;

final class Booking implements JsonSerializable
{
    public function __construct(
        public readonly int $roomId,
        public readonly string $guestName,
        public readonly DateTimeImmutable $checkIn,
        public readonly DateTimeImmutable $checkOut,
        public readonly ?int $id = null
    ){
        if($this->checkIn >= $this->checkOut) throw new InvalidArgumentException("Check-in date must be before check-out date");
        if(trim($this->guestName) === "") throw new InvalidArgumentException("Guest name required");
    }
        public function nights():int {
            return $this->checkOut->diff($this->checkIn)->days;
        }
    
        public function totalPrice(float $pricePerNight):float {    
            return $this->nights() * $pricePerNight;
        }

        public function jsonSerialize(): array
        {
            return [
                'id' => $this->id,
                'roomId' => $this->roomId,
                'guestName' => $this->guestName,
                'checkIn' => $this->checkIn->format('Y-m-d'),
                'checkOut' => $this->checkOut->format('Y-m-d'),
            ];
        }
}