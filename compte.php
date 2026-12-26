<?php
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/fonctions.php';
require_once __DIR__ . '/includes/connexion.php';
header('Cache-Control: no-store');

$mode = ($_GET['action'] ?? '') === 'inscription' ? 'inscription' : 'connexion';
$nom = $email = $erreur = '';
$message = $_SESSION['message_compte'] ?? '';
unset($_SESSION['message_compte']);
$clientId = isset($_SESSION['hotel_client_id']) ? (int) $_SESSION['hotel_client_id'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = champ($_POST, 'action');
    $nom = champ($_POST, 'nom');
    $email = mb_strtolower(champ($_POST, 'email'), 'UTF-8');
    $mdp = $_POST['mot_de_passe'] ?? '';
    if (!bonJeton('csrf_compte')) {
        $erreur = 'Formulaire expiré. Actualisez et recommencez.';
    } elseif ($action === 'deconnexion') {
        unset($_SESSION['hotel_client_id'], $_SESSION['hotel_client_nom'], $_SESSION['hotel_client_email']);
        unset($_SESSION['csrf_compte'], $_SESSION['csrf_reservation']);
        session_regenerate_id(true);
        $_SESSION['message_compte'] = 'Vous êtes déconnecté.';
        header('Location: compte.php', true, 303);
        exit;
    } elseif (!in_array($action, ['connexion', 'inscription'], true)) {
        $erreur = 'Action non reconnue.';
    } else {
        $mode = $action;
        if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)
            || !is_string($mdp) || $mdp === '' || strlen($mdp) > 72 || str_contains($mdp, "\0")) {
            $erreur = 'Vérifiez votre adresse et votre mot de passe.';
        } elseif ($mode === 'inscription' && ($nom === '' || mb_strlen($nom) > 100 || strlen($mdp) < 10)) {
            $erreur = 'Saisissez un nom et un mot de passe d’au moins 10 caractères.';
        } else {
            try {
                if ($mode === 'inscription') {
                    $requete = $pdo->prepare(
                        "INSERT INTO utilisateurs (nom, email, mot_de_passe_hash, role)
                         VALUES (:nom, :email, :hash, 'client')"
                    );
                    $requete->execute(['nom' => $nom, 'email' => $email, 'hash' => password_hash($mdp, PASSWORD_DEFAULT)]);
                    $compte = ['id' => $pdo->lastInsertId(), 'nom' => $nom, 'email' => $email];
                } else {
                    $requete = $pdo->prepare(
                        "SELECT id, nom, email, mot_de_passe_hash FROM utilisateurs WHERE email = :email AND role = 'client'"
                    );
                    $requete->execute(['email' => $email]);
                    $compte = $requete->fetch();
                    if (!$compte || !password_verify($mdp, $compte['mot_de_passe_hash'])) {
                        $compte = null;
                        $erreur = 'Identifiants incorrects.';
                    }
                }
                if ($compte) {
                    session_regenerate_id(true);
                    $_SESSION['hotel_client_id'] = (int) $compte['id'];
                    $_SESSION['hotel_client_nom'] = $compte['nom'];
                    $_SESSION['hotel_client_email'] = $compte['email'];
                    unset($_SESSION['csrf_compte'], $_SESSION['csrf_reservation']);
                    $_SESSION['message_compte'] = $mode === 'inscription' ? 'Compte créé.' : 'Vous êtes connecté.';
                    header('Location: compte.php', true, 303);
                    exit;
                }
            } catch (PDOException $exception) {
                if (($exception->errorInfo[1] ?? null) === 1062) {
                    $erreur = 'Impossible de créer ce compte avec cette adresse. Essayez de vous connecter.';
                } else {
                    error_log($exception->getMessage());
                    $erreur = 'Opération indisponible. Réessayez.';
                }
            }
        }
    }
}

$sejours = [];
if ($clientId > 0) {
    $q = $pdo->prepare(
        'SELECT r.id, r.date_arrivee, r.date_depart, r.statut, t.nom
         FROM reservations r JOIN chambres c ON c.id = r.chambre_id
         JOIN types_chambres t ON t.id = c.type_chambre_id
         WHERE r.utilisateur_id = :id ORDER BY r.id DESC'
    );
    $q->execute(['id' => $clientId]);
    $sejours = $q->fetchAll();
}
$statuts = ['en_attente' => 'En attente', 'confirmee' => 'Confirmée', 'annulee' => 'Annulée'];
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Mon compte - Royal Azur Hotel</title><link rel="stylesheet" href="css/style.css?v=4"></head>
<body>
<?php require __DIR__ . '/includes/header.php'; ?>
<main>
<section class="titre-page"><h2>Mon compte</h2><p>Connectez-vous pour retrouver vos réservations.</p></section>
<section class="page-reservation"><div class="bloc-reservation"><div class="bloc-formulaire">
    <?php if ($message !== ''): ?><p role="status"><?= e($message) ?></p><?php endif; ?>
    <?php if ($erreur !== ''): ?><p role="alert"><?= e($erreur) ?></p><?php endif; ?>
    <?php if ($clientId > 0): ?>
        <h3>Bonjour <?= e($_SESSION['hotel_client_nom']) ?></h3>
        <a class="btn-principal" href="reservation.php">Réserver une chambre</a>
        <h3>Mes réservations</h3>
        <?php if (!$sejours): ?><p>Aucune réservation liée à ce compte.</p><?php endif; ?>
        <ul>
            <?php foreach ($sejours as $sejour): ?>
                <li>N° <?= (int) $sejour['id'] ?> · <?= e($sejour['nom']) ?> ·
                    <?= e($sejour['date_arrivee']) ?> au <?= e($sejour['date_depart']) ?> · <?= e($statuts[$sejour['statut']] ?? '') ?></li>
            <?php endforeach; ?>
        </ul>
        <form class="formulaire-reservation" method="post" action="compte.php">
            <input type="hidden" name="csrf" value="<?= e(jeton('csrf_compte')) ?>">
            <input type="hidden" name="action" value="deconnexion">
            <button class="btn-envoyer" type="submit">Se déconnecter</button>
        </form>
    <?php else: ?>
        <h3><?= $mode === 'inscription' ? 'Inscription' : 'Connexion' ?></h3>
        <form class="formulaire-reservation" method="post" action="compte.php">
            <input type="hidden" name="csrf" value="<?= e(jeton('csrf_compte')) ?>">
            <input type="hidden" name="action" value="<?= e($mode) ?>">
            <?php if ($mode === 'inscription'): ?>
                <label for="nom">Nom complet</label><input id="nom" name="nom" value="<?= e($nom) ?>" maxlength="100" required>
            <?php endif; ?>
            <label for="email">E-mail</label><input id="email" name="email" type="email" value="<?= e($email) ?>" maxlength="254" autocomplete="username" required>
            <label for="mdp">Mot de passe</label>
            <input id="mdp" name="mot_de_passe" type="password" autocomplete="<?= $mode === 'inscription' ? 'new-password' : 'current-password' ?>" required <?= $mode === 'inscription' ? 'minlength="10"' : '' ?>>
            <button class="btn-envoyer" type="submit"><?= $mode === 'inscription' ? 'Créer mon compte' : 'Me connecter' ?></button>
        </form>
        <?php if ($mode === 'inscription'): ?>
            <p>Déjà inscrit ? <a href="compte.php">Se connecter</a></p>
        <?php else: ?>
            <p>Pas encore de compte ? <a href="compte.php?action=inscription">S’inscrire</a></p>
        <?php endif; ?>
    <?php endif; ?>
</div></div></section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
</body></html>
