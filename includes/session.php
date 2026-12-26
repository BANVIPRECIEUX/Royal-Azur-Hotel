<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.use_strict_mode', '1');
    session_name('RoyalAzurHotel');
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);
    session_start();
}

function estAdministrateur(PDO $pdo): bool
{
    if (empty($_SESSION['hotel_admin_id'])) {
        return false;
    }
    $requete = $pdo->prepare('SELECT role FROM utilisateurs WHERE id = :id');
    $requete->execute(['id' => (int) $_SESSION['hotel_admin_id']]);
    if ($requete->fetchColumn() === 'admin') {
        return true;
    }
    unset($_SESSION['hotel_admin_id'], $_SESSION['hotel_admin_nom']);
    return false;
}

function exigerAdministrateur(PDO $pdo): void
{
    header('Cache-Control: no-store');
    if (!estAdministrateur($pdo)) {
        header('Location: reservations.php', true, 303);
        exit;
    }
}
