<?php
require_once __DIR__ . '/fonctions.php';
$pageCourante = basename($_SERVER['SCRIPT_NAME'] ?? '');
$liensPublics = [
    'index.php' => 'Accueil', 'chambres.php' => 'Chambres', 'restaurants.php' => 'Restaurants',
    'services.php' => 'Services', 'apropos.php' => 'À propos', 'contact.php' => 'Contact',
    'compte.php' => 'Mon compte', 'reservation.php' => 'Réserver',
];
?>
<header>
    <h1>Royal Azur Hotel</h1>
    <nav aria-label="Navigation principale">
        <?php foreach ($liensPublics as $lien => $libelle): ?>
            <?php $classe = trim(($lien === 'reservation.php' ? 'btn-reserver ' : '') . ($lien === $pageCourante ? 'active' : '')); ?>
            <a href="<?= e($lien) ?>"<?= $classe !== '' ? ' class="' . e($classe) . '"' : '' ?>
                <?= $lien === $pageCourante ? 'aria-current="page"' : '' ?>><?= e($libelle) ?></a>
        <?php endforeach; ?>
    </nav>
</header>
