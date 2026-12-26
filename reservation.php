<?php
require_once __DIR__ . '/includes/connexion.php';
require_once __DIR__ . '/includes/traitement_reservation.php';

$requete = $pdo->prepare(
    'SELECT id, nom, tarif_nuit FROM types_chambres ORDER BY tarif_nuit'
);
$requete->execute();
$typesChambres = $requete->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>
        Royal Azur Hotel - Réservation
    </title>
    <link href="css/style.css?v=3" rel="stylesheet" />
</head>

<body>
    <?php require __DIR__ . '/includes/header.php'; ?>
    <main>
        <section class="titre-page">
            <h2>
                Réserver une chambre
            </h2>
            <p>
                Choisissez votre chambre et préparez votre séjour à Casablanca.
            </p>
        </section>
        <section class="page-reservation">
            <div class="bloc-reservation">
                <div class="bloc-formulaire">
                    <h3>
                        Votre réservation
                    </h3>
                    <p>
                        Renseignez les informations de votre séjour.
                    </p>
                    <?php if ($erreur !== ''): ?>
                        <div class="encart-rappel" role="alert"><p><?= eReservation($erreur) ?></p></div>
                    <?php endif; ?>
                    <?php if ($confirmation !== ''): ?>
                        <div class="encart-rappel" role="status"><p><?= eReservation($confirmation) ?></p></div>
                    <?php endif; ?>

                    <form action="reservation.php" method="post" class="formulaire-reservation">
                        <input type="hidden" name="csrf" value="<?= eReservation($_SESSION['csrf_reservation']) ?>">

                        <label for="chambre">Type de chambre</label>
                        <select id="chambre" name="chambre" required>
                            <option value="">Choisissez un type de chambre</option>
                            <?php foreach ($typesChambres as $type): ?>
                                <option value="<?= (int) $type['id'] ?>"<?= $valeurs['chambre'] === (string) $type['id'] ? ' selected' : '' ?>>
                                    <?= eReservation($type['nom']) ?>
                                    - <?= number_format((float) $type['tarif_nuit'], 2, ',', ' ') ?> € / nuit
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <label for="arrivee">Date d'arrivée</label>
                        <input id="arrivee" name="arrivee" type="date"
                            value="<?= eReservation($valeurs['arrivee']) ?>" required>

                        <label for="depart">Date de départ</label>
                        <input id="depart" name="depart" type="date"
                            value="<?= eReservation($valeurs['depart']) ?>" required>

                        <label for="personnes">Nombre de personnes</label>
                        <select id="personnes" name="personnes" required>
                            <?php for ($i = 1; $i <= 4; $i++): ?>
                                <option value="<?= $i ?>"<?= $valeurs['personnes'] === (string) $i ? ' selected' : '' ?>>
                                    <?= $i ?> <?= $i === 1 ? 'personne' : 'personnes' ?>
                                </option>
                            <?php endfor; ?>
                        </select>

                        <label for="nom">Nom complet</label>
                        <input id="nom" name="nom" type="text" maxlength="100" placeholder="Entrez votre nom complet"
                            value="<?= eReservation($valeurs['nom']) ?>" required>

                        <label for="email">Adresse e-mail</label>
                        <input id="email" name="email" type="email" maxlength="254" placeholder="Entrez votre adresse e-mail"
                            value="<?= eReservation($valeurs['email']) ?>" required>

                        <label for="demande">Demande spéciale</label>
                        <textarea id="demande" name="demande" maxlength="1000" placeholder="Exemple : chambre calme, lit double, arrivée tardive..."><?= eReservation($valeurs['demande']) ?></textarea>

                        <button class="btn-envoyer" type="submit">Valider la demande</button>
                    </form>
                </div>
                <div class="bloc-resume">
                    <h3>
                        Votre séjour
                    </h3>
                    <p>
                        Un aperçu des tarifs de nos chambres.
                    </p>
                    <div class="liste-resume">
                        <?php foreach ($typesChambres as $type): ?>
                            <div class="ligne-resume">
                                <span><?= eReservation($type['nom']) ?></span>
                                <strong><?= number_format((float) $type['tarif_nuit'], 2, ',', ' ') ?> € / nuit</strong>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="encart-rappel">
                        <p><strong>Informations :</strong> aucun paiement en ligne n’est demandé.</p>
                    </div>
                </div>
            </div>
        </section>
        <section class="zone-plus">
            <div class="section-centre">
                <h2 class="titre-section">
                    Comment se passe la réservation ?
                </h2>
                <p class="texte-section">
                    Trois étapes pour préparer votre séjour.
                </p>
                <div class="liste-etapes">
                    <div class="etape">
                        <div class="numero-etape">
                            1
                        </div>
                        <h3>
                            Choisir
                        </h3>
                        <p>
                            Choisissez une chambre adaptée à vos besoins.
                        </p>
                    </div>
                    <div class="etape">
                        <div class="numero-etape">
                            2
                        </div>
                        <h3>
                            Remplir
                        </h3>
                        <p>
                            Indiquez vos coordonnées et vos dates de séjour.
                        </p>
                    </div>
                    <div class="etape">
                        <div class="numero-etape">
                            3
                        </div>
                        <h3>
                            Valider
                        </h3>
                        <p>
                            Vérifiez les informations de votre séjour.
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <?php require __DIR__ . '/includes/footer.php'; ?>
</body>

</html>
