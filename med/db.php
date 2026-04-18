<?php
declare(strict_types=1);


$DB_HOST = getenv("MEDLINK_DB_HOST") ?: "127.0.0.1";
$DB_PORT = getenv("MEDLINK_DB_PORT") ?: "3306";
$DB_NAME = getenv("MEDLINK_DB_NAME") ?: "medlink";
$DB_USER = getenv("MEDLINK_DB_USER") ?: "root";
$DB_PASS = getenv("MEDLINK_DB_PASS") ?: "";

$pdo = null;

try {
  $dsn = "mysql:host={$DB_HOST};port={$DB_PORT};dbname={$DB_NAME};charset=utf8mb4";
  $pdo = new PDO($dsn, $DB_USER, $DB_PASS, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
  ]);
} catch (Throwable $error) {
  $pdo = null;
}
