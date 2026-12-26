<?php
require __DIR__ . '/../includes/admin_donnees.php';
$titreAdmin = 'Paramètres';
require __DIR__ . '/../includes/admin_entete.php';
?>
<section class="panneau"><h3>Configuration du projet</h3>
    <ul><li>Établissement : Royal Azur Hotel, Casablanca.</li><li>Fuseau horaire des réservations : Africa/Casablanca.</li>
    <li>Paiement en ligne : désactivé.</li><li>Ces informations sont affichées en lecture seule.</li></ul>
    <a class="bouton secondaire" href="reservations.php">Retour aux réservations ou déconnexion</a>
</section>
<?php require __DIR__ . '/../includes/admin_pied.php'; ?>
