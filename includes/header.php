<?php
require_once __DIR__ . '/fonctions.php';
$nomProfil = !empty($_SESSION['hotel_client_id']) ? trim((string) ($_SESSION['hotel_client_nom'] ?? '')) : '';
$partiesProfil = preg_split('/\s+/u', $nomProfil, -1, PREG_SPLIT_NO_EMPTY) ?: [];
$prenomProfil = $partiesProfil[0] ?? '';
$initialesProfil = $prenomProfil !== '' ? mb_substr($prenomProfil, 0, 1, 'UTF-8') : '';
if (count($partiesProfil) > 1) {
    $initialesProfil .= mb_substr($partiesProfil[count($partiesProfil) - 1], 0, 1, 'UTF-8');
}
if ($initialesProfil !== '') {
    $initialesProfil = mb_strtoupper($initialesProfil, 'UTF-8');
}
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
            <?php if ($lien === 'compte.php' && $prenomProfil !== ''): ?>
                <details class="menu-client">
                    <summary aria-label="Ouvrir le menu du compte de <?= e($prenomProfil) ?>">
                        <span class="initiales-client" aria-hidden="true"><?= e($initialesProfil) ?></span>
                        <span class="prenom-client"><?= e($prenomProfil) ?></span>
                        <span aria-hidden="true">▾</span>
                    </summary>
                    <div class="liens-client">
                        <a href="compte.php#mon-profil">Mon profil</a>
                        <a href="compte.php#mes-reservations">Mes réservations</a>
                        <form method="post" action="compte.php">
                            <input type="hidden" name="csrf" value="<?= e(jeton('csrf_compte')) ?>">
                            <input type="hidden" name="action" value="deconnexion">
                            <button type="submit">Se déconnecter</button>
                        </form>
                    </div>
                </details>
                <?php continue; ?>
            <?php endif; ?>
            <?php $classe = trim(($lien === 'reservation.php' ? 'btn-reserver ' : '') . ($lien === $pageCourante ? 'active' : '')); ?>
            <a href="<?= e($lien) ?>"<?= $classe !== '' ? ' class="' . e($classe) . '"' : '' ?>
                <?= $lien === $pageCourante ? 'aria-current="page"' : '' ?>><?= e($libelle) ?></a>
        <?php endforeach; ?>
    </nav>
</header>
