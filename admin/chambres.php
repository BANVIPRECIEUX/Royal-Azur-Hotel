<?php
require __DIR__ . '/../includes/admin_donnees.php';
$titreAdmin = 'Gestion des chambres';
$chambres = adminLire($pdo, "SELECT c.numero,t.nom,t.capacite,t.tarif_nuit,t.photo,t.description,
    EXISTS (SELECT 1 FROM reservations r WHERE r.chambre_id=c.id
        AND r.statut='confirmee' AND r.date_arrivee <= :jour1 AND r.date_depart > :jour2) AS occupee
    FROM chambres c JOIN types_chambres t ON t.id=c.type_chambre_id ORDER BY t.id, c.numero",
    ['jour1'=>$aujourdhui,'jour2'=>$aujourdhui]);
$numerosParType = [];
foreach ($chambres as $chambre) {
    $numerosParType[$chambre['nom']][] = $chambre['numero'];
}
require __DIR__ . '/../includes/admin_entete.php';
?>
<p class="soustitre">Une fiche par chambre physique. Occupation confirmée au <?= e($aujourdhui) ?>.</p>
<section class="panneau" aria-label="Inventaire des chambres">
    <h3>Inventaire : <?= count($chambres) ?> chambres</h3>
    <?php if (!$numerosParType): ?>
        <p>Aucune chambre enregistrée.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($numerosParType as $type => $numeros): ?>
                <li><strong><?= e($type) ?> : <?= count($numeros) ?></strong> (<?= e(implode(', ', $numeros)) ?>)</li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
<div class="cartes-chambres">
    <?php foreach ($chambres as $c): ?>
        <article class="carte-chambre"><img src="../<?= e(photoChambre($c['photo'])) ?>" alt="<?= e($c['nom']) ?>">
        <div class="detail"><h3>Chambre <?= e($c['numero']) ?> · <?= e($c['nom']) ?></h3>
        <p><?= (int) $c['capacite'] ?> personne(s) · <?= e($c['description']) ?></p>
        <p>Tarif : <strong><?= e(prix($c['tarif_nuit'])) ?> / nuit</strong></p>
        <span class="statut <?= (int) $c['occupee'] === 1 ? 'non' : 'ok' ?>"><?= (int) $c['occupee'] === 1 ? 'Occupée' : 'Sans séjour confirmé aujourd’hui' ?></span>
        </div></article>
    <?php endforeach; ?>
</div>
<?php require __DIR__ . '/../includes/admin_pied.php'; ?>
