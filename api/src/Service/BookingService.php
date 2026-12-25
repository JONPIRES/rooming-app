<?php
declare(strict_types=1);

namespace App\Service;

use App\Booking;
use App\Exception\BookingConflictException;
use App\Repository\BookingRepository;
use App\Repository\RoomRepository;
use DateTimeImmutable;
use InvalidArgumentException;

final class BookingService
{
    public function __construct(
        private readonly BookingRepository $bookings,
        private readonly RoomRepository $rooms,
    ) {}

    public function create(Booking $booking): Booking
    {
        if ($booking->checkIn < new DateTimeImmutable('today')) {
            throw new InvalidArgumentException('Check-in date cannot be in the past');
        }

        if ($this->rooms->findById($booking->roomId) === null) {
            throw new InvalidArgumentException('Room not found');
        }

        if ($this->bookings->hasOverlap($booking->roomId, $booking->checkIn, $booking->checkOut)) {
            throw new BookingConflictException('Room is already booked for those dates');
        }

        return $this->bookings->create($booking);
    }

    public function findAll(): array
    {
       return $this->bookings->findAll();
    }
}
