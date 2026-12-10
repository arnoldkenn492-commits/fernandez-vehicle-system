<?php
declare(strict_types=1);

$dsn = 'mysql:host=127.0.0.1;dbname=fernandez2450400;charset=utf8mb4';
$pdo = new PDO($dsn, 'fernandez2450400', 'fernandez2450400', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
