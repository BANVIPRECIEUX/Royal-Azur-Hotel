<?php
require __DIR__ . '/../includes/admin_donnees.php';

$titreAdmin = 'Messages';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_var(champ($_POST, 'id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if (champ($_POST, 'action') !== 'supprimer' || !bonJeton('csrf_messages') || $id === false) {
        $_SESSION['retour_messages'] = ['texte' => 'La suppression n’a pas été effectuée. Réessayez.', 'ok' => false];
    } else {
        try {
            $requete = $pdo->prepare('DELETE FROM messages_contact WHERE id = :id');
            $requete->bindValue(':id', $id, PDO::PARAM_INT);
            $requete->execute();
            $ok = $requete->rowCount() === 1;
            $_SESSION['retour_messages'] = [
                'texte' => $ok ? 'Message supprimé.' : 'Ce message n’existe plus.',
                'ok' => $ok,
            ];
        } catch (PDOException $exception) {
            error_log($exception->getMessage());
            $_SESSION['retour_messages'] = ['texte' => 'Impossible de supprimer le message.', 'ok' => false];
        }
    }
    header('Location: messages.php', true, 303);
    exit;
}

$retour = $_SESSION['retour_messages'] ?? null;
unset($_SESSION['retour_messages']);
$confirmation = null;
$id = filter_var(champ($_GET, 'supprimer'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id !== false) {
    $requete = $pdo->prepare('SELECT id, nom, sujet FROM messages_contact WHERE id = :id');
    $requete->execute(['id' => $id]);
    $confirmation = $requete->fetch();
    if (!$confirmation) {
        $retour = ['texte' => 'Ce message est introuvable.', 'ok' => false];
    }
}

$messages = adminLire($pdo, 'SELECT id, nom, email, sujet, message, date_envoi
    FROM messages_contact ORDER BY id DESC LIMIT 100');
require __DIR__ . '/../includes/admin_entete.php';
?>
<p class="soustitre">Messages reçus via le formulaire de contact (100 derniers).</p>
<?php if ($retour): ?>
    <p class="statut <?= $retour['ok'] ? 'ok' : 'non' ?>" role="<?= $retour['ok'] ? 'status' : 'alert' ?>">
        <?= e($retour['texte']) ?>
    </p>
<?php endif; ?>
<?php if ($confirmation): ?>
    <section class="panneau" aria-labelledby="confirmation-message">
        <h3 id="confirmation-message">Supprimer ce message ?</h3>
        <p>« <?= e($confirmation['sujet']) ?> », de <?= e($confirmation['nom']) ?>. Cette action est définitive.</p>
        <form method="post" action="messages.php" class="outils">
            <input type="hidden" name="csrf" value="<?= e(jeton('csrf_messages')) ?>">
            <input type="hidden" name="action" value="supprimer">
            <input type="hidden" name="id" value="<?= (int) $confirmation['id'] ?>">
            <button type="submit" class="bouton">Confirmer la suppression</button>
            <a class="bouton secondaire" href="messages.php">Retour sans supprimer</a>
        </form>
    </section>
<?php endif; ?>
<section class="panneau">
    <h3>Boîte de réception</h3>
    <div class="table-scroll"><table>
        <thead><tr><th>Date</th><th>Expéditeur</th><th>Sujet</th><th>Message</th><th>Action</th></tr></thead>
        <tbody>
        <?php if (!$messages): ?><tr><td colspan="5">Aucun message reçu.</td></tr><?php endif; ?>
        <?php foreach ($messages as $m): ?>
            <tr>
                <td><?= e($m['date_envoi']) ?></td>
                <td><?= e($m['nom']) ?><br><?= e($m['email']) ?></td>
                <td><?= e($m['sujet']) ?></td>
                <td><?= nl2br(e($m['message'])) ?></td>
                <td><a class="bouton secondaire" href="?supprimer=<?= (int) $m['id'] ?>">Supprimer</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
</section>
<?php require __DIR__ . '/../includes/admin_pied.php'; ?>
