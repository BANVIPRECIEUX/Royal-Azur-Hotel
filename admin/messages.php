<?php
require __DIR__ . '/../includes/admin_donnees.php';
$titreAdmin = 'Messages';
$messages = adminLire($pdo, 'SELECT nom,email,sujet,message,date_envoi FROM messages_contact ORDER BY id DESC LIMIT 100');
require __DIR__ . '/../includes/admin_entete.php';
?>
<p class="soustitre">Messages reçus via le formulaire de contact (100 derniers).</p>
<section class="panneau"><h3>Boîte de réception</h3>
<div class="table-scroll"><table><thead><tr><th>Date</th><th>Expéditeur</th><th>Sujet</th><th>Message</th></tr></thead><tbody>
<?php if (!$messages): ?><tr><td colspan="4">Aucun message reçu.</td></tr><?php endif; ?>
<?php foreach ($messages as $m): ?>
<tr><td><?= e($m['date_envoi']) ?></td><td><?= e($m['nom']) ?><br><?= e($m['email']) ?></td>
<td><?= e($m['sujet']) ?></td><td><?= nl2br(e($m['message'])) ?></td></tr>
<?php endforeach; ?>
</tbody></table></div></section>
<?php require __DIR__ . '/../includes/admin_pied.php'; ?>
