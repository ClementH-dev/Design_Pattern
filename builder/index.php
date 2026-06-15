<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Config\DatabaseConfig;
use App\Director\QueryDirector;
use App\Factory\QueryBuilderFactory;

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->safeLoad();

$builderType = DatabaseConfig::getConnectionType();
echo "Using DB_CONNECTION: {$builderType}\n";

$builder = QueryBuilderFactory::fromConnection($builderType);

$director = new QueryDirector($builder);
$query = $director->buildSelectQuery(
    'users',
    ['id', 'name'],
    "active = 1"
);

echo $query->getSQL();
echo "\n";
$query2 = $director->buildSelectQuery(
    'products',
    ['id', 'name', 'price']
);

echo $query2->getSQL();
echo "\n";