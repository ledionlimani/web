<?php
declare(strict_types=1);
session_start();

define('APP_NAME', 'Kawasaki Moto');
define('BASE_URL', '/kawasaki_moto'); // Folder name in C:\xampp\htdocs

date_default_timezone_set('Europe/Belgrade'); // Kosovo local time; valid PHP timezone ID

$dbHost = 'localhost';
$dbName = 'kawasaki_moto';
$dbUser = 'root';
$dbPass = '';

try {
    $pdo = new PDO(
        "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
        $dbUser,
        $dbPass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES => false]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit('Lidhja me databazën dështoi. Kontrollo config/config.php dhe importo database.sql.');
}
