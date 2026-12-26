<?php require_once __DIR__ . '/includes/session.php'; ?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>
        Royal Azur Hotel - Services
    </title>
    <link href="css/style.css?v=3" rel="stylesheet" />
    <link rel="stylesheet" href="css/compte.css?v=1">
</head>

<body>
    <?php require __DIR__ . '/includes/header.php'; ?>
    <main>
        <section class="titre-page">
            <h2>
                Nos services
            </h2>
            <p>
                Tout ce qu'il faut pour rendre le séjour plus agréable et plus pratique.
            </p>
        </section>
        <section class="page-services">
            <div class="section-centre">
                <h2 class="titre-section">
                    Les services de notre hôtel
                </h2>
                <p class="texte-section">
                    Profitez de services pensés pour rendre votre séjour encore plus agréable.
                </p>
                <div class="liste-services">
                    <div class="service">
                        <div class="icone-service">
                            🍽️
                        </div>
                        <h3>
                            Restaurant
                        </h3>
                        <p>
                            Une salle de restauration pour les petits-déjeuners, déjeuners et dîners.
                        </p>
                    </div>
                    <div class="service">
                        <div class="icone-service">
                            🏊
                        </div>
                        <h3>
                            Piscine
                        </h3>
                        <p>
                            Un espace détente pour profiter d'un moment calme pendant le séjour.
                        </p>
                    </div>
                    <div class="service">
                        <div class="icone-service">
                            📶
                        </div>
                        <h3>
                            Wi‑Fi
                        </h3>
                        <p>
                            Une connexion Internet disponible dans les principales zones de l'hôtel.
                        </p>
                    </div>
                    <div class="service">
                        <div class="icone-service">
                            🚗
                        </div>
                        <h3>
                            Parking
                        </h3>
                        <p>
                            Des places prévues pour les véhicules de nos visiteurs.
                        </p>
                    </div>
                    <div class="service">
                        <div class="icone-service">
                            🔔
                        </div>
                        <h3>
                            Réception 24h/24 · 7j/7
                        </h3>
                        <p>
                            Un service d'accueil accessible à toute heure pour orienter les clients.
                        </p>
                    </div>
                    <div class="service">
                        <div class="icone-service">
                            💼
                        </div>
                        <h3>
                            Salle de réunion
                        </h3>
                        <p>
                            Un espace pensé pour les rencontres professionnelles ou les réunions.
                        </p>
                    </div>
                </div>
            </div>
        </section>
        <section class="zone-plus">
            <div class="section-centre">
                <h2 class="titre-section">
                    Des petits plus appréciés
                </h2>
                <p class="texte-section">
                    Quelques éléments qui améliorent l'expérience du visiteur.
                </p>
                <div class="liste-choix">
                    <div class="choix">
                        <h3>
                            Accueil chaleureux
                        </h3>
                        <p>
                            Un personnel présenté comme aimable, disponible et attentif.
                        </p>
                    </div>
                    <div class="choix">
                        <h3>
                            Espaces soignés
                        </h3>
                        <p>
                            Des espaces propres, lumineux et agréables à parcourir.
                        </p>
                    </div>
                    <div class="choix">
                        <h3>
                            Réservation simple
                        </h3>
                        <p>
                            Une rubrique claire pour préparer facilement un séjour.
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <?php require __DIR__ . '/includes/footer.php'; ?>
</body>

</html>