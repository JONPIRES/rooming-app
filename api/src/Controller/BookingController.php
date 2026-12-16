<?php
declare(strict_types=1);

namespace App\Controller;

use App\Booking;
use App\Service\BookingService;
use DateTimeImmutable;
use InvalidArgumentException;

final class BookingController
{
    public function __construct(
       private readonly BookingService $bookingService
    ) {}

    public function list():array
    {
        return $this->bookingService->findAll();
    }

    public function create():Booking
    {
        $data = json_decode(file_get_contents('php://input'), true, flags: JSON_THROW_ON_ERROR);
        $roomId = $data['roomId'] ?? null;
        $guestName = $data['guestName'] ?? null;
        $checkIn = $data['checkIn'] ?? null;
        $checkOut = $data['checkOut'] ?? null;

        foreach (['guestName', 'checkIn', 'checkOut'] as $field) 
        {
            $current = $data[$field] ?? null;
            if (!is_string($current) || trim($current) === '') {
                throw new InvalidArgumentException("$field is required");
            }
        }

        if(!is_int($roomId) || $roomId < 1 )throw new InvalidArgumentException('invalid room id');
        $in = $this->parseDate($checkIn, 'checkIn');
        $out = $this->parseDate($checkOut, 'checkOut');
        $booking = new Booking($roomId,$guestName,$in,$out);
        return $this->bookingService->create($booking);
    }

    private function parseDate(string $value, string $field): DateTimeImmutable
    {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);

        // PHP rolls impossible dates over (Feb 30 -> Mar 2), so compare with the input
        if ($date === false || $date->format('Y-m-d') !== $value) {
            throw new InvalidArgumentException("$field must be a valid date (YYYY-MM-DD)");
        }

        return $date;
    }
}