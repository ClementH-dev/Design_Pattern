<?php

namespace App\Factory;

use App\Builder\MySQLQueryBuilder;
use App\Builder\PostgreSQLQueryBuilder;
use App\Builder\QueryBuilderInterface;
use InvalidArgumentException;

class QueryBuilderFactory
{
    public static function fromConnection(string $connection): QueryBuilderInterface
    {
        return match ($connection) {
            'mysql' => new MySQLQueryBuilder(),
            'pgsql' => new PostgreSQLQueryBuilder(),
            default => throw new InvalidArgumentException("Unsupported DB_CONNECTION: {$connection}"),
        };
    }
}
