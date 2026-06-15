<?php
require 'src/Core/Singleton.php';
require 'src/Services/Database.php';

$db1 = Database::getInstance();
$db2 = Database::getInstance();

var_dump($db1 === $db2); // true