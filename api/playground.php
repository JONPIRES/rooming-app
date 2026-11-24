<?php
declare(strict_types=1);

require_once __DIR__ . '/src/Room.php';
require_once __DIR__ . '/src/Booking.php';

// 1. Room class
//    TODO: use constructor property promotion (public readonly ...)
//    fields: id (int), name (string), pricePerNight (float)


// 2. Booking class
//    TODO: fields: roomId (int), guestName (string),
//          checkIn (DateTimeImmutable), checkOut (DateTimeImmutable)


// 3. Overlap check
//    TODO: return true if the two bookings are for the same room AND their dates overlap
//    rule: a.checkIn < b.checkOut AND a.checkOut > b.checkIn
function overlaps(Booking $a, Booking $b): bool
{
    return $a->roomId === $b->roomId && $a->checkIn < $b->checkOut && $a->checkOut > $b->checkIn;
}

// 4. Try it out
$room = new Room(1, "Deluxe", 120.0);
// var_dump($room);

// TODO: create 3 bookings:
$booking1 = new Booking(1, "John Doe", new DateTimeImmutable("2026-12-01"), new DateTimeImmutable("2026-12-05"));
$booking2 = new Booking(1, "Jane Doe", new DateTimeImmutable("2026-12-04"), new DateTimeImmutable("2026-12-07"));
$booking3 = new Booking(1, "Jim Doe", new DateTimeImmutable("2026-12-05"), new DateTimeImmutable("2026-12-08"));

// var_dump(overlaps($booking1, $booking2));
// var_dump(overlaps($booking1, $booking3));
// var_dump(overlaps($booking2, $booking3));

var_dump($booking1->totalPrice($room->pricePerNight));