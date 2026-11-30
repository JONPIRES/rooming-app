<?php
declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Controller\RoomController;
use App\Database\ConnectionFactory;
use App\Repository\RoomRepository;


header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$controller = new RoomController(new RoomRepository(ConnectionFactory::create()));

try {
    $controller = new RoomController(new RoomRepository(ConnectionFactory::create()));

    if($method === 'GET' && $path === '/rooms') {

    echo json_encode($controller->list());
    exit;
}
else if ($method === "POST" && $path === '/rooms'){

    $controller->create();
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
} catch (Throwable $e) {
    error_log((string) $e);
    http_response_code(500);
    echo json_encode(['error' => 'Internal server error']);
}


http_response_code(404);
echo json_encode(['error' => 'Not found']);