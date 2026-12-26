<?php

$hote = getenv('AZUR_DB_HOST') ?: '127.0.0.1';
$port = getenv('AZUR_DB_PORT') ?: '3306';
$base = getenv('AZUR_DB_NAME') ?: 'hotel_royal_azur';
$utilisateur = getenv('AZUR_DB_USER') ?: 'root'; // Configuration XAMPP locale
$motDePasse = getenv('AZUR_DB_PASSWORD');
$dsn = "mysql:host=$hote;port=$port;dbname=$base;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $utilisateur, $motDePasse === false ? '' : $motDePasse, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    http_response_code(503);
    exit('Base indisponible. Démarrez MySQL et vérifiez l’import de sql/base.sql.');
}
