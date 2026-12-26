<?php require_once __DIR__ . '/includes/session.php'; ?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>
        Royal Azur Hotel - À propos
    </title>
    <link href="css/style.css?v=3" rel="stylesheet" />
    <link rel="stylesheet" href="css/compte.css?v=1">
</head>

<body>
    <?php require __DIR__ . '/includes/header.php'; ?>
    <main>
        <section class="titre-page">
            <h2>
                À propos de notre hôtel
            </h2>
            <p>
                Découvrez notre histoire, notre accueil et nos engagements.
            </p>
        </section>
        <section class="page-apropos">
            <div class="contenu-apropos">
                <div class="bloc-texte">
                    <h2>
                        Bienvenue à Royal Azur Hotel
                    </h2>
                    <p>
                        Situé à Casablanca, Royal Azur Hotel vous accueille dans un cadre élégant et chaleureux, où chaque détail contribue à votre confort.
                    </p>
                    <p>
                        Nos chambres associent calme et modernité. Notre équipe veille à vous offrir une expérience agréable, que votre visite soit professionnelle ou personnelle.
                    </p>
                    <p>
                        Notre engagement : un accueil attentionné, des espaces soignés et des services adaptés à vos besoins.
                    </p>
                </div>
                <div class="bloc-image">
                </div>
            </div>
            <div class="section-centre">
                <div class="liste-valeurs">
                    <div class="valeur">
                        <h3>
                            Confort
                        </h3>
                        <p>
                            Des chambres pensées pour le repos et le bien-être.
                        </p>
                    </div>
                    <div class="valeur">
                        <h3>
                            Accueil
                        </h3>
                        <p>
                            Une ambiance simple et rassurante pour les visiteurs.
                        </p>
                    </div>
                    <div class="valeur">
                        <h3>
                            Qualité
                        </h3>
                        <p>
                            Une présentation soignée et des rubriques utiles.
                        </p>
                    </div>
                </div>
            </div>
        </section>
        <section class="bloc-stats">
            <div class="section-centre">
                <h2 class="titre-section">
                    Quelques repères
                </h2>
                <p class="texte-section">
                    Des services pour vous accompagner tout au long de votre séjour.
                </p>
                <div class="grille-stats">
                    <div class="bloc-stat">
                        <strong>
                            3
                        </strong>
                        <p>
                            Catégories de chambres
                        </p>
                    </div>
                    <div class="bloc-stat">
                        <strong>
                            6
                        </strong>
                        <p>
                            Services mis en avant
                        </p>
                    </div>
                    <div class="bloc-stat">
                        <strong>
                            24h/24
                        </strong>
                        <p>
                            Réception et accueil
                        </p>
                    </div>
                    <div class="bloc-stat">
                        <strong>
                            7j/7
                        </strong>
                        <p>
                            Disponibilité de notre équipe
                        </p>
                    </div>
                </div>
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