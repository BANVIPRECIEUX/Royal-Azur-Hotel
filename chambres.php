<?php
require_once __DIR__ . '/includes/session.php';
require __DIR__ . '/includes/catalogue.php';
$arrivee = champ($_GET,'arrivee');
$depart = champ($_GET,'depart');
$nombre = filter_var(champ($_GET,'personnes'), FILTER_VALIDATE_INT, ['options'=>['min_range'=>1,'max_range'=>4]]);
$filtre = $arrivee !== '' || $depart !== '';
$aujourdhui = (new DateTimeImmutable('now', new DateTimeZone('Africa/Casablanca')))->format('Y-m-d');
$valide = $filtre && dateIsoValide($arrivee) && dateIsoValide($depart) && $arrivee >= $aujourdhui && $depart > $arrivee && $nombre !== false;
$catalogue = $valide ? catalogueChambres($pdo,$arrivee,$depart,$nombre) : catalogueChambres($pdo);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>
        Royal Azur Hotel - Chambres
    </title>
    <link href="css/style.css?v=3" rel="stylesheet" />
    <link rel="stylesheet" href="css/compte.css?v=1">
</head>

<body>
    <?php require __DIR__ . '/includes/header.php'; ?>
    <main>
        <section class="titre-chambres">
            <h2>
                Nos chambres
            </h2>
            <p>
                Découvrez nos différentes chambres et choisissez celle qui vous convient.
            </p>
        </section>
        <section class="chambres">
            <div class="section-centre">
                <h2 class="titre-section">
                    Découvrez nos chambres
                </h2>
                <p class="texte-section">
                    Trois types de chambres pour des besoins différents.
                </p>
                <?php if ($valide): ?>
                    <p class="texte-section">Séjour du <?= e($arrivee) ?> au <?= e($depart) ?> · <?= (int) $nombre ?> personne(s).
                        <a href="index.php">Changer les dates</a></p>
                <?php elseif ($filtre): ?>
                    <p role="alert">Les dates ou le nombre de personnes sont invalides. <a href="index.php">Revenir à la recherche</a>.</p>
                <?php endif; ?>
                <div class="liste-chambres">
                    <?php if (!$catalogue): ?><p>Aucun type disponible pour ce séjour.</p><?php endif; ?>
                    <?php foreach ($catalogue as $type): ?>
                    <article class="fiche-chambre">
                        <img src="<?= e(photoChambre($type['photo'])) ?>" alt="<?= e($type['nom']) ?>" loading="lazy">
                        <div class="fiche-description">
                            <h3><?= e($type['nom']) ?></h3>
                            <p><?= e($type['description']) ?></p>
                            <div class="liste-equipements">
                                <span>👥 <?= (int) $type['capacite'] ?> personne(s)</span>
                                <span>✦ Wi-Fi · Climatisation</span>
                            </div>
                        </div>
                        <div class="fiche-tarif">
                            <p>À partir de</p><strong><?= e(prix($type['tarif_nuit'])) ?></strong><small>/ nuit</small>
                            <a class="btn-principal" href="<?= e(lienReservationCatalogue((int) $type['id'], $valide ? $arrivee : '', $valide ? $depart : '', $valide ? $nombre : 1)) ?>">Réserver</a>
                        </div>
                    </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <section class="info-reservation">
            <div class="section-centre">
                <h2 class="titre-section">
                    Prêt à réserver votre chambre ?
                </h2>
                <p class="texte-section">
                    Passez maintenant à la rubrique Réservation pour compléter votre demande.
                </p>
                <a class="btn-reservation" href="reservation.php">
                    Faire une réservation
                </a>
            </div>
        </section>
    </main>
    <?php require __DIR__ . '/includes/footer.php'; ?>
</body>

</html>