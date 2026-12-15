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
    public function create(Booking $booking ): Booking
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO bookings(guest_name, room_id, check_in, check_out)
            VALUES (:guest_name, :room_id, :check_in, :check_out)'
        );
        $checkInFormat = $booking->checkIn->format("Y-m-d");
        $checkOutFormat = $booking->checkOut->format('Y-m-d');
        $statement->execute(['guest_name' => $booking->guestName, 'room_id' => $booking->roomId, 'check_in' => $checkInFormat, 'check_out' => $checkOutFormat,]);
        $id = $this->pdo->lastInsertId();
        return new Booking($booking->roomId, $booking->guestName, $booking->checkIn, $booking->checkOut, (int)$id);
    }

    public function hasOverlap(int $roomId, DateTimeImmutable $checkIn, DateTimeImmutable $checkOut): bool
{
    $statement = $this->pdo->prepare(
        'SELECT 1 FROM bookings
         WHERE room_id = :room_id
           AND check_in < :check_out
           AND check_out > :check_in
         LIMIT 1'
    );
    $statement->execute([
        'room_id'   => $roomId,
        'check_in'  => $checkIn->format('Y-m-d'),
        'check_out' => $checkOut->format('Y-m-d'),
    ]);

    return $statement->fetchColumn() !== false;
}
}