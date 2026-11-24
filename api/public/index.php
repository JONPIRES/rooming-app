<?php
declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Room;

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);


// TODO: if $method is GET and $path is /rooms:
//       echo $rooms as JSON, then exit;

// TODO: otherwise set the 404 status and echo ['error' => 'Not found'] as JSON

$rooms = [
    new Room(1, "Room 1", 100),
    new Room(2, "Room 2", 200),
    new Room(3, "Room 3", 300),
];

if($method === 'GET' && $path === '/rooms') {
    echo json_encode($rooms);
    exit;
}

http_response_code(404);
echo json_encode(['error' => 'Not found']);