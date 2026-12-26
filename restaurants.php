<?php require_once __DIR__ . '/includes/session.php'; ?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>
        Restaurants - Royal Azur Hotel
    </title>
    <link href="css/style.css?v=3" rel="stylesheet" />
    <link rel="stylesheet" href="css/compte.css?v=1">
</head>

<body>
    <?php require __DIR__ . '/includes/header.php'; ?>
    <main>
        <section class="titre-page">
            <h2>
                Nos restaurants
            </h2>
            <p>
                Une invitation à découvrir des saveurs marocaines et internationales.
            </p>
        </section>
        <section class="page-restaurants">
            <div class="section-centre">
                <p class="surtitre">
                    UNE EXPÉRIENCE GASTRONOMIQUE
                </p>
                <h2 class="titre-section">
                    Saveurs et découvertes
                </h2>
                <p class="texte-section">
                    Quatre espaces, quatre ambiances pour accompagner chaque moment de votre séjour.
                </p>
                <div class="liste-restaurants">
                    <article class="restaurant">
                        <div class="visuel-resto resto-marocain">
                            <span>
                                ✦
                            </span>
                            <strong>
                                Le Palais Marocain
                            </strong>
                        </div>
                        <div class="infos-resto">
                            <p class="surtitre">
                                CUISINE MAROCAINE
                            </p>
                            <h3>
                                Le Palais Marocain
                            </h3>
                            <p>
                                Découvrez les saveurs de la tradition marocaine, entre tajines, couscous et spécialités régionales dans un cadre chaleureux.
                            </p>
                            <div class="resto-faits">
                                <span>
                                    🍽 Cuisine traditionnelle
                                </span>
                                <span>
                                    🕒 Déjeuner et dîner
                                </span>
                                <span>
                                    ✧ Ambiance élégante
                                </span>
                            </div>
                            <a class="btn-principal" href="contact.php">
                                Nous contacter
                            </a>
                        </div>
                    </article>
                    <article class="restaurant">
                        <div class="visuel-resto resto-italien">
                            <span>
                                ❦
                            </span>
                            <strong>
                                La Terrazza
                            </strong>
                        </div>
                        <div class="infos-resto">
                            <p class="surtitre">
                                CUISINE ITALIENNE
                            </p>
                            <h3>
                                La Terrazza
                            </h3>
                            <p>
                                Une carte aux accents méditerranéens : pâtes, spécialités italiennes et plats préparés pour les amateurs de cuisine conviviale.
                            </p>
                            <div class="resto-faits">
                                <span>
                                    🍝 Spécialités italiennes
                                </span>
                                <span>
                                    🕒 Déjeuner et dîner
                                </span>
                                <span>
                                    ✧ Cadre raffiné
                                </span>
                            </div>
                            <a class="btn-principal" href="contact.php">
                                Nous contacter
                            </a>
                        </div>
                    </article>
                    <article class="restaurant">
                        <div class="visuel-resto resto-piscine">
                            <span>
                                ☀
                            </span>
                            <strong>
                                Azur Pool Restaurant
                            </strong>
                        </div>
                        <div class="infos-resto">
                            <p class="surtitre">
                                AU BORD DE LA PISCINE
                            </p>
                            <h3>
                                Azur Pool Restaurant
                            </h3>
                            <p>
                                Une cuisine légère, des boissons fraîches et une atmosphère décontractée, idéale pour profiter des journées ensoleillées.
                            </p>
                            <div class="resto-faits">
                                <span>
                                    🥗 Cuisine légère
                                </span>
                                <span>
                                    🕒 Service en journée
                                </span>
                                <span>
                                    ✧ Terrasse et détente
                                </span>
                            </div>
                            <a class="btn-principal" href="contact.php">
                                Nous contacter
                            </a>
                        </div>
                    </article>
                    <article class="restaurant">
                        <div class="visuel-resto resto-lounge">
                            <span>
                                ♛
                            </span>
                            <strong>
                                Le Grand Lounge
                            </strong>
                        </div>
                        <div class="infos-resto">
                            <p class="surtitre">
                                LOUNGE &amp; PÂTISSERIES
                            </p>
                            <h3>
                                Le Grand Lounge
                            </h3>
                            <p>
                                Un salon accueillant pour savourer un café, partager une pâtisserie ou se retrouver autour d'une boisson.
                            </p>
                            <div class="resto-faits">
                                <span>
                                    ☕ Cafés et pâtisseries
                                </span>
                                <span>
                                    🕒 Toute la journée
                                </span>
                                <span>
                                    ✧ Espace détente
                                </span>
                            </div>
                            <a class="btn-principal" href="contact.php">
                                Nous contacter
                            </a>
                        </div>
                    </article>
                </div>
            </div>
        </section>
        <section class="info-reservation">
            <div class="section-centre">
                <h2 class="titre-section">
                    Prolongez votre expérience
                </h2>
                <p class="texte-section">
                    Découvrez nos chambres et profitez pleinement de votre séjour.
                </p>
                <a class="btn-reservation" href="chambres.php">
                    Découvrir nos chambres
                </a>
            </div>
        </section>
    </main>
    <?php require __DIR__ . '/includes/footer.php'; ?>
</body>

</html>