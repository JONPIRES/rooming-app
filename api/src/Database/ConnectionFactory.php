<?php
declare(strict_types=1);

namespace App\Database;

use PDO;

final class ConnectionFactory
{
    public static function create(): PDO
    {
        // The defaults match compose.yaml and are for local development only
        $host = getenv('DB_HOST') ?: '127.0.0.1';
        $port = getenv('DB_PORT') ?: '3307';
        $name = getenv('DB_NAME') ?: 'rooming';
        $user = getenv('DB_USER') ?: 'rooming';
        $password = getenv('DB_PASSWORD') ?: 'rooming';

        return new PDO("mysql:host=$host;port=$port;dbname=$name;charset=utf8mb4", $user, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            // Let MySQL prepare statements itself instead of PDO imitating it
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
}
