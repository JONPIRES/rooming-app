<?php
declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Database\ConnectionFactory;
use App\Repository\RoomRepository;


header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);


if($method === 'GET' && $path === '/rooms') {
    $repo = new RoomRepository(ConnectionFactory::create());

    echo json_encode($repo->findAll());
    exit;
}

http_response_code(404);
echo json_encode(['error' => 'Not found']);