<?php
require __DIR__ . '/../includes/admin_donnees.php';
$titreAdmin = 'Clients';
$clients = adminLire($pdo, 'SELECT email_client, MAX(nom_client) AS nom, COUNT(*) AS nombre,
    MAX(date_arrivee) AS derniere_arrivee FROM reservations GROUP BY email_client
    ORDER BY derniere_arrivee DESC, email_client');
require __DIR__ . '/../includes/admin_entete.php';
?>
<p class="soustitre">Clients ayant une réservation, avec ou sans compte.</p>
<section class="panneau"><h3>Clients des réservations</h3>
<div class="table-scroll"><table><thead><tr><th>Nom</th><th>E-mail</th><th>Réservations</th><th>Dernière date d’arrivée</th></tr></thead><tbody>
<?php if (!$clients): ?><tr><td colspan="4">Aucun client pour le moment.</td></tr><?php endif; ?>
<?php foreach ($clients as $c): ?>
<tr><td><?= e($c['nom']) ?></td><td><?= e($c['email_client']) ?></td>
<td><?= (int) $c['nombre'] ?></td><td><?= e($c['derniere_arrivee']) ?></td></tr>
<?php endforeach; ?>
</tbody></table></div></section>
<?php require __DIR__ . '/../includes/admin_pied.php'; ?>
