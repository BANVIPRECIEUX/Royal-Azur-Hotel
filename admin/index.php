<?php
require __DIR__ . '/../includes/admin_donnees.php';
$titreAdmin = 'Tableau de bord';
$stats = adminLire($pdo, "SELECT COUNT(*) AS total, COUNT(CASE WHEN statut='en_attente' THEN 1 END) AS attente,
    COUNT(CASE WHEN statut='confirmee' THEN 1 END) AS confirmees,
    COUNT(CASE WHEN statut='annulee' THEN 1 END) AS annulees FROM reservations")[0];
$dernieres = adminLire($pdo, 'SELECT r.id,r.nom_client,r.date_arrivee,r.date_depart,r.statut,c.numero
    FROM reservations r JOIN chambres c ON c.id=r.chambre_id ORDER BY r.id DESC LIMIT 5');
require __DIR__ . '/../includes/admin_entete.php';
?>
<p class="soustitre">Vue d’ensemble des réservations de l’hôtel.</p>
<div class="outils">
    <a class="bouton" href="reservations.php">Gérer les réservations</a>
    <a class="bouton secondaire" href="../reservation.php">Nouvelle réservation</a>
</div>
<div class="grille-stats">
    <?php foreach (['total'=>'Réservations','attente'=>'En attente','confirmees'=>'Confirmées','annulees'=>'Annulées'] as $cle=>$libelle): ?>
        <section class="carte-stat panneau"><h3><?= e($libelle) ?></h3><p><strong><?= (int) $stats[$cle] ?></strong></p></section>
    <?php endforeach; ?>
</div>
<section class="panneau"><h3>Dernières réservations</h3>
    <div class="table-scroll"><table>
        <thead><tr><th>N°</th><th>Client</th><th>Chambre</th><th>Arrivée</th><th>Départ</th><th>Statut</th></tr></thead>
        <tbody>
        <?php if (!$dernieres): ?><tr><td colspan="6">Aucune réservation.</td></tr><?php endif; ?>
        <?php foreach ($dernieres as $r): ?>
            <tr><td><a href="reservations.php?modifier=<?= (int) $r['id'] ?>">R<?= str_pad((string) (int) $r['id'], 3, '0', STR_PAD_LEFT) ?></a></td>
            <td><?= e($r['nom_client']) ?></td><td><?= e($r['numero']) ?></td><td><?= e($r['date_arrivee']) ?></td>
            <td><?= e($r['date_depart']) ?></td><td><?= e($etiquettes[$r['statut']] ?? '') ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
</section>
<?php require __DIR__ . '/../includes/admin_pied.php'; ?>
