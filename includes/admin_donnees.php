<?php
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/connexion.php';
require_once __DIR__ . '/fonctions.php';
exigerAdministrateur($pdo);

function adminLire(PDO $pdo, string $sql, array $parametres = []): array
{
    $q = $pdo->prepare($sql);
    $q->execute($parametres);
    return $q->fetchAll();
}

$etiquettes = ['en_attente' => 'En attente', 'confirmee' => 'Confirmée', 'annulee' => 'Annulée'];
$aujourdhui = (new DateTimeImmutable('now', new DateTimeZone('Africa/Casablanca')))->format('Y-m-d');
