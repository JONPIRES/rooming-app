<?php
declare(strict_types=1);


final class Booking
{
    public function __construct(
        public readonly int $roomId,
        public readonly string $guestName,
        public readonly DateTimeImmutable $checkIn,
        public readonly DateTimeImmutable $checkOut,
         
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
}