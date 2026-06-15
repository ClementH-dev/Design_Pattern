<?php

namespace App\Config;

use InvalidArgumentException;

class DatabaseConfig
{
    public static function getConnectionType(): string
    {
        $connection = $_ENV['DB_CONNECTION'] ?? $_SERVER['DB_CONNECTION'] ?? getenv('DB_CONNECTION');

        if (!is_string($connection) || trim($connection) === '') {
            throw new InvalidArgumentException('DB_CONNECTION is missing. Set it in your .env file.');
        }

        return strtolower(trim($connection));
    }
}
