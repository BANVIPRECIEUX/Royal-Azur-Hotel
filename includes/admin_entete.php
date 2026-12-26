<?php
$liens = [
    'index.php' => ['⌂', 'Tableau de bord'], 'reservations.php' => ['▦', 'Réservations'],
    'chambres.php' => ['▰', 'Chambres'], 'clients.php' => ['♙', 'Clients'],
    'messages.php' => ['✉', 'Messages'], 'statistiques.php' => ['▥', 'Statistiques'],
    'parametres.php' => ['⚙', 'Paramètres'],
];
$courant = basename($_SERVER['SCRIPT_NAME'] ?? '');
?>
<!doctype html>
<html lang="fr">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($titreAdmin) ?> - Administration Royal Azur Hotel</title>
<link href="style-admin.css?v=4" rel="stylesheet"></head>
<body><div class="admin-layout">
<aside class="sidebar">
    <div class="brand"><div class="couronne">♛</div><h1>ROYAL AZUR<br>HOTEL</h1><p>Espace administrateur</p></div>
    <nav aria-label="Menu administration">
    <?php foreach ($liens as $url => [$icone, $nom]): ?>
        <a href="<?= e($url) ?>"<?= $courant === $url ? ' class="active" aria-current="page"' : '' ?>>
            <span class="icone"><?= e($icone) ?></span> <?= e($nom) ?>
        </a>
    <?php endforeach; ?>
    </nav>
    <a class="retour" href="../index.php">↩ Retour au site public</a>
</aside>
<div class="contenu">
<header class="topbar"><h2><?= e($titreAdmin) ?></h2>
<div class="profil"><span class="avatar">A</span><?= e($_SESSION['hotel_admin_nom'] ?? 'Administrateur') ?></div></header>
<main class="interieur">
