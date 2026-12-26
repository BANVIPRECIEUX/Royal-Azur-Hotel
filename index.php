<?php
require_once __DIR__ . '/includes/session.php';
require __DIR__ . '/includes/catalogue.php';
$catalogue = catalogueChambres($pdo);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>
        Royal Azur Hotel - Accueil
    </title>
    <link href="css/style.css?v=3" rel="stylesheet" />
    <link rel="stylesheet" href="css/compte.css?v=1">
</head>

<body>
    <?php require __DIR__ . '/includes/header.php'; ?>
    <main>
        <section class="accueil">
            <h2>
                Bienvenue à Royal Azur Hotel
            </h2>
            <p>
                Un hôtel moderne à Casablanca pour un séjour confortable, élégant et reposant.
            </p>
            <div class="groupe-boutons">
                <a class="btn-chambres" href="chambres.php">
                    Découvrir nos chambres
                </a>
                <a class="btn-secondaire" href="reservation.php">
                    Réserver maintenant
                </a>
            </div>
        </section>
        <section class="recherche-chambres">
            <h2>
                Préparez votre séjour
            </h2>
            <form action="chambres.php" class="form-recherche" method="get">
                <div class="champ-recherche">
                    <label for="arrivee">
                        Date d'arrivée
                    </label>
                    <input id="arrivee" name="arrivee" required="" type="date" />
                </div>
                <div class="champ-recherche">
                    <label for="depart">
                        Date de départ
                    </label>
                    <input id="depart" name="depart" required="" type="date" />
                </div>
                <div class="champ-recherche">
                    <label for="personnes">
                        Personnes
                    </label>
                    <select id="personnes" name="personnes">
                        <option value="1">
                            1 personne
                        </option>
                        <option selected="" value="2">
                            2 personnes
                        </option>
                        <option value="3">
                            3 personnes
                        </option>
                        <option value="4">
                            4 personnes
                        </option>
                    </select>
                </div>
                <button class="btn-rechercher" type="submit">
                    Voir les chambres
                </button>
            </form>
        </section>
        <section class="catalogue-accueil">
            <div class="section-centre">
                <h2 class="titre-section">
                    Nos chambres
                </h2>
                <p class="texte-section">
                    Choisissez la formule qui convient à votre séjour.
                </p>
                <div class="liste-chambres">
                    <?php foreach ($catalogue as $type): ?>
                        <div class="chambre">
                            <img loading="lazy" src="<?= e(photoChambre($type['photo'])) ?>" alt="<?= e($type['nom']) ?>">
                            <h3><?= e($type['nom']) ?></h3>
                            <p><?= e($type['description']) ?> · <?= e(prix($type['tarif_nuit'])) ?> / nuit</p>
                            <a class="btn-principal" href="<?= e(lienReservationCatalogue((int) $type['id'])) ?>">Réserver</a>
                        </div>
                    <?php endforeach; ?>
                </div>
                <a class="btn-secondaire" href="chambres.php">Voir toutes les chambres</a>
            </div>
        </section>
        <section class="bloc-avantages">
            <div class="section-centre">
                <h2 class="titre-section">
                    Pourquoi choisir notre hôtel ?
                </h2>
                <p class="texte-section">
                    Le confort, la tranquillité et l’élégance au cœur de Casablanca.
                </p>
                <div class="liste-avantages">
                    <div class="avantage">
                        <h3>
                            Bon emplacement
                        </h3>
                        <p>
                            Une adresse privilégiée pour découvrir Casablanca et ses environs.
                        </p>
                    </div>
                    <div class="avantage">
                        <h3>
                            Confort
                        </h3>
                        <p>
                            Des espaces pensés pour le repos, la détente et le bien-être.
                        </p>
                    </div>
                    <div class="avantage">
                        <h3>
                            Service
                        </h3>
                        <p>
                            Une équipe d'accueil disponible et un accompagnement de qualité.
                        </p>
                    </div>
                </div>
            </div>
        </section>
        <section class="restos-accueil">
            <div class="section-centre">
                <p class="surtitre">
                    NOS RESTAURANTS
                </p>
                <h2 class="titre-section">
                    Une expérience gastronomique
                </h2>
                <p class="texte-section">
                    Quatre univers culinaires pour savourer chaque instant.
                </p>
                <div class="mini-restaurants">
                    <div>
                        <span>
                            ✦
                        </span>
                        <h3>
                            Le Palais Marocain
                        </h3>
                        <p>
                            Cuisine marocaine
                        </p>
                    </div>
                    <div>
                        <span>
                            ❦
                        </span>
                        <h3>
                            La Terrazza
                        </h3>
                        <p>
                            Cuisine italienne
                        </p>
                    </div>
                    <div>
                        <span>
                            ☀
                        </span>
                        <h3>
                            Azur Pool Restaurant
                        </h3>
                        <p>
                            Au bord de la piscine
                        </p>
                    </div>
                    <div>
                        <span>
                            ♛
                        </span>
                        <h3>
                            Le Grand Lounge
                        </h3>
                        <p>
                            Café et pâtisseries
                        </p>
                    </div>
                </div>
                <a class="btn-principal" href="restaurants.php">
                    Découvrir les restaurants
                </a>
            </div>
        </section>
        <section class="avis-clients">
            <div class="section-centre">
                <h2 class="titre-section">
                    Ce que disent nos clients
                </h2>
                <p class="texte-section">
                    Le confort et la qualité de l’accueil au cœur de chaque séjour.
                </p>
                <div class="liste-avis">
                    <article class="avis">
                        <p aria-label="5 étoiles" class="etoiles">
                            ★★★★★
                        </p>
                        <p class="commentaire">
                            « Une chambre très agréable, lumineuse et confortable. Tout est pensé pour se sentir bien pendant le séjour. »
                        </p>
                        <p class="auteur-avis">
                            Séjour en couple
                        </p>
                    </article>
                    <article class="avis">
                        <p aria-label="5 étoiles" class="etoiles">
                            ★★★★★
                        </p>
                        <p class="commentaire">
                            « Un accueil attentionné et des espaces soignés. J’ai particulièrement apprécié le calme et la propreté. »
                        </p>
                        <p class="auteur-avis">
                            Voyage professionnel
                        </p>
                    </article>
                    <article class="avis">
                        <p aria-label="5 étoiles" class="etoiles">
                            ★★★★★
                        </p>
                        <p class="commentaire">
                            « Une belle ambiance et une suite spacieuse. Un cadre idéal pour profiter d’un moment de détente. »
                        </p>
                        <p class="auteur-avis">
                            Séjour en famille
                        </p>
                    </article>
                </div>
                <p class="note-avis">
                    Avis présentés à titre illustratif.
                </p>
            </div>
        </section>
    </main>
    <?php require __DIR__ . '/includes/footer.php'; ?>
</body>

</html>