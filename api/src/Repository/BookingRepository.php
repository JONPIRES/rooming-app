<?php
declare(strict_types=1);

namespace App\Repository;

use App\Booking;
use DateTimeImmutable;
use PDO;

final class BookingRepository
{
    public function __construct(private readonly PDO $pdo) {}

    /** @return Booking[] */
    public function findAll():array
    {
        $rows = $this->pdo->query('SELECT id, room_id, guest_name, check_in, check_out  FROM bookings ORDER BY id')->fetchAll();
        $bookings = [];

        foreach ($rows as $row) {
            $checkIn = new DateTimeImmutable($row['check_in']);
            $checkOut = new DateTimeImmutable($row['check_out']);
            $bookings[] = new Booking((int)$row['room_id'], $row['guest_name'], $checkIn , $checkOut, (int)$row['id']);
        }

        return $bookings;
    }

    /** @return Booking */
    public function create(string $guestName, int $roomId , DateTimeImmutable $checkIn, DateTimeImmutable $checkOut ): Booking
    {
        //this will be used to check in the overlap function in the service that will be created
        // $booking = new Booking((int)$roomId, $guestName, $checkIn, $checkOut);
        // $bookingService->overlaps($booking)

        $statement = $this->pdo->prepare(
            'INSERT INTO bookings(guest_name, room_id, check_in, check_out)
            VALUES (:guest_name, :room_id, :check_in, :check_out)'
        );
        $checkInFormat = $checkIn->format("Y-m-d");
        $checkOutFormat = $checkOut->format('Y-m-d');
        $statement->execute(['guest_name' => $guestName, 'room_id' => $roomId, 'check_in' => $checkInFormat, 'check_out' => $checkOutFormat,]);
        $id = $this->pdo->lastInsertId();
        return new Booking((int)$roomId, $guestName, $checkIn, $checkOut, (int)$id);
    }
}