<?php
require __DIR__ . '/../includes/admin_donnees.php';
$titreAdmin = 'Statistiques';
$stats = adminLire($pdo, "SELECT t.nom, COUNT(r.id) AS total,
    COUNT(CASE WHEN r.statut='confirmee' THEN 1 END) AS confirmees,
    COUNT(CASE WHEN r.statut='en_attente' THEN 1 END) AS attente,
    COUNT(CASE WHEN r.statut='annulee' THEN 1 END) AS annulees
    FROM types_chambres t LEFT JOIN chambres c ON c.type_chambre_id=t.id
    LEFT JOIN reservations r ON r.chambre_id=c.id GROUP BY t.id,t.nom ORDER BY t.nom");
require __DIR__ . '/../includes/admin_entete.php';
?>
<p class="soustitre">Réservations par type de chambre et par statut. Aucun paiement n’est enregistré.</p>
<section class="panneau"><h3>Répartition des demandes</h3><div class="table-scroll">
<table><thead><tr><th>Type</th><th>Total</th><th>Confirmées</th><th>En attente</th><th>Annulées</th></tr></thead><tbody>
<?php foreach ($stats as $r): ?>
<tr><td><?= e($r['nom']) ?></td><td><?= (int) $r['total'] ?></td><td><?= (int) $r['confirmees'] ?></td>
<td><?= (int) $r['attente'] ?></td><td><?= (int) $r['annulees'] ?></td></tr>
<?php endforeach; ?>
</tbody></table></div></section>
<?php require __DIR__ . '/../includes/admin_pied.php'; ?>
