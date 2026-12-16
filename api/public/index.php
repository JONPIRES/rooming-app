<?php
declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Controller\BookingController;
use App\Controller\RoomController;
use App\Database\ConnectionFactory;
use App\Exception\BookingConflictException;
use App\Repository\BookingRepository;
use App\Repository\RoomRepository;
use App\Service\BookingService;

header('Content-Type: application/json');
ini_set('display_errors', '0');

$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

try {
    $pdo = ConnectionFactory::create();
    $roomRepo = new RoomRepository($pdo);
    $bookingRepo = new BookingRepository($pdo);

    $roomController = new RoomController($roomRepo);
    $bookingService = new BookingService($bookingRepo, $roomRepo);
    $bookingController = new BookingController($bookingService);

    //Booking Routes

    if($method === 'GET' && $path === '/bookings') {

    echo json_encode($bookingController->list());
    exit;
}else if ($method === 'POST' && $path === '/bookings'){
    echo json_encode($bookingController->create());
    http_response_code(201);
    exit;
}

    // Room Routes 

    if($method === 'GET' && $path === '/rooms') {

    echo json_encode($roomController->list());
    exit;
}
else if ($method === "POST" && $path === '/rooms'){
    $room = $roomController->create();
    http_response_code(201);
    echo json_encode($room);
    exit;
}

    http_response_code(404);
    echo json_encode(['error' => 'Not found']);

}catch (JsonException) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid JSON']);
} catch (InvalidArgumentException $e) {
    http_response_code(400);
    echo json_encode(['error' => $e->getMessage()]);
} catch (BookingConflictException $e) {
    http_response_code(409);
    echo json_encode(['error' => $e->getMessage()]);
} catch (Throwable $e) {
    error_log((string) $e);
    http_response_code(500);
    echo json_encode(['error' => 'Internal server error']);
}

