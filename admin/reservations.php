<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/fonctions.php';
header('Cache-Control: no-store');
require_once __DIR__ . '/../includes/connexion.php';

function eAdminReservation(string $texte): string
{
    return htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
}

function champAdminReservation(string $cle): string
{
    $valeur = $_POST[$cle] ?? '';
    return is_string($valeur) ? trim($valeur) : '';
}

function entierAdminReservation($valeur): ?int
{
    if (!is_string($valeur) && !is_int($valeur)) {
        return null;
    }
    $id = filter_var($valeur, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $id === false ? null : $id;
}

function dateAdminReservation(string $date): bool
{
    return preg_match('/^([0-9]{4})-([0-9]{2})-([0-9]{2})$/D', $date, $m) === 1
        && checkdate((int) $m[2], (int) $m[3], (int) $m[1]);
}

function dateAfficheeReservation(string $date): string
{
    return implode('/', array_reverse(explode('-', $date)));
}

function delaiAvantArrivee(string $date, string $statut, DateTimeImmutable $aujourdhui): string
{
    if ($statut === 'annulee' || !dateAdminReservation($date)) {
        return '—';
    }

    $arrivee = new DateTimeImmutable($date, $aujourdhui->getTimezone());
    $jours = (int) $aujourdhui->diff($arrivee)->format('%r%a');

    if ($jours < 0) {
        return $statut === 'en_attente' ? 'En retard' : 'Date d’arrivée passée';
    }
    if ($jours === 0) {
        return 'Aujourd’hui';
    }

    return 'Dans ' . $jours . ($jours === 1 ? ' jour' : ' jours');
}

function retourAdminReservation(string $message, string $type = 'ok', string $suite = ''): void
{
    $_SESSION['hotel_reservation_flash'] = ['message' => $message, 'type' => $type];
    header('Location: reservations.php' . $suite, true, 303);
    exit;
}

$aujourdhui = new DateTimeImmutable('today', new DateTimeZone('Africa/Casablanca'));

$statuts = [
    'en_attente' => ['En attente', ''],
    'confirmee' => ['Confirmée', 'ok'],
    'annulee' => ['Annulée', 'non'],
];

$_SESSION['hotel_reservation_csrf'] ??= bin2hex(random_bytes(32));
$jetonSession = $_SESSION['hotel_reservation_csrf'];
$estAdmin = estAdministrateur($pdo);
$action = champAdminReservation('action');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jeton = $_POST['csrf'] ?? '';
    if (!is_string($jeton) || !hash_equals($jetonSession, $jeton)) {
        retourAdminReservation('Formulaire expiré. Réessayez.', 'non');
    }

    if ($action === 'connexion') {
        $email = champAdminReservation('email');
        $motDePasse = $_POST['mot_de_passe'] ?? '';
        if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)
            || !is_string($motDePasse) || $motDePasse === '' || strlen($motDePasse) > 4096) {
            retourAdminReservation('Identifiants incorrects.', 'non');
        }

        $requete = $pdo->prepare(
            'SELECT id, nom, mot_de_passe_hash, role FROM utilisateurs WHERE email = :email'
        );
        $requete->execute(['email' => $email]);
        $compte = $requete->fetch();
        if (!$compte || $compte['role'] !== 'admin' ||
            !password_verify($motDePasse, $compte['mot_de_passe_hash'])) {
            retourAdminReservation('Identifiants incorrects.', 'non');
        }

        session_regenerate_id(true);
        $_SESSION['hotel_admin_id'] = (int) $compte['id'];
        $_SESSION['hotel_admin_nom'] = $compte['nom'];
        $_SESSION['hotel_reservation_csrf'] = bin2hex(random_bytes(32));
        retourAdminReservation('Connexion administrateur réussie.');
    }

    if (!$estAdmin) {
        retourAdminReservation('Connectez-vous avec un compte administrateur.', 'non');
    }

    if ($action === 'deconnexion') {
        unset($_SESSION['hotel_admin_id'], $_SESSION['hotel_admin_nom']);
        session_regenerate_id(true);
        $_SESSION['hotel_reservation_csrf'] = bin2hex(random_bytes(32));
        retourAdminReservation('Vous êtes déconnecté.');
    }

    if (!in_array($action, ['modifier', 'supprimer'], true)) {
        retourAdminReservation('Action non reconnue.', 'non');
    }
    $id = entierAdminReservation($_POST['id'] ?? null);
    if ($id === null) {
        retourAdminReservation('Réservation inconnue.', 'non');
    }

    if ($action === 'supprimer') {
        $requete = $pdo->prepare('DELETE FROM reservations WHERE id = :id');
        $requete->execute(['id' => $id]);
        retourAdminReservation($requete->rowCount() ? 'Réservation supprimée.' : 'Réservation introuvable.');
    }

    $nom = champAdminReservation('nom');
    $email = champAdminReservation('email');
    $arrivee = champAdminReservation('arrivee');
    $depart = champAdminReservation('depart');
    $personnes = entierAdminReservation($_POST['personnes'] ?? null);
    $statut = champAdminReservation('statut');
    $demande = champAdminReservation('demande');
    $retourEdition = '?modifier=' . $id;

    if ($nom === '' || mb_strlen($nom) > 100 || strlen($email) > 254
        || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($demande) > 1000
        || !dateAdminReservation($arrivee) || !dateAdminReservation($depart)
        || $depart <= $arrivee || $personnes === null || !isset($statuts[$statut])) {
        $_SESSION['hotel_reservation_saisie'] = compact('id', 'nom', 'email', 'arrivee', 'depart', 'personnes', 'statut', 'demande');
        retourAdminReservation('Vérifiez les champs et choisissez un départ après l’arrivée.', 'non', $retourEdition);
    }

    try {
        $requete = $pdo->prepare(
            'SELECT r.chambre_id, c.type_chambre_id FROM reservations r
             JOIN chambres c ON c.id = r.chambre_id WHERE r.id = :id'
        );
        $requete->execute(['id' => $id]);
        $chambre = $requete->fetch();
        if (!$chambre) {
            retourAdminReservation('Réservation introuvable.', 'non');
        }

        $pdo->beginTransaction();
        // Même verrou que pour une réservation publique du même type.
        $type = $pdo->prepare('SELECT capacite FROM types_chambres WHERE id = :id FOR UPDATE');
        $type->execute(['id' => (int) $chambre['type_chambre_id']]);
        $capacite = $type->fetchColumn();
        if ($capacite === false || $personnes > (int) $capacite) {
            throw new DomainException('Le nombre de personnes dépasse la capacité de la chambre.');
        }

        if ($statut !== 'annulee') {
            $conflit = $pdo->prepare(
                "SELECT id FROM reservations
                 WHERE chambre_id = :chambre AND id <> :id
                 AND statut IN ('en_attente', 'confirmee')
                 AND date_arrivee < :depart AND date_depart > :arrivee LIMIT 1"
            );
            $conflit->execute([
                'chambre' => (int) $chambre['chambre_id'],
                'id' => $id, 'depart' => $depart, 'arrivee' => $arrivee,
            ]);
            if ($conflit->fetchColumn() !== false) {
                throw new DomainException('Cette chambre est déjà attribuée sur une partie de ces dates.');
            }
        }

        $modification = $pdo->prepare(
            'UPDATE reservations SET nom_client = :nom, email_client = :email,
             date_arrivee = :arrivee, date_depart = :depart, nb_personnes = :personnes,
             statut = :statut, demande_speciale = :demande WHERE id = :id'
        );
        $modification->execute([
            'nom' => $nom, 'email' => $email, 'arrivee' => $arrivee,
            'depart' => $depart, 'personnes' => $personnes, 'statut' => $statut,
            'demande' => $demande === '' ? null : $demande, 'id' => $id,
        ]);
        $pdo->commit();
        retourAdminReservation('Réservation mise à jour.');
    } catch (DomainException $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $_SESSION['hotel_reservation_saisie'] = compact('id', 'nom', 'email', 'arrivee', 'depart', 'personnes', 'statut', 'demande');
        retourAdminReservation($exception->getMessage(), 'non', $retourEdition);
    } catch (PDOException $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log($exception->getMessage());
        $_SESSION['hotel_reservation_saisie'] = compact('id', 'nom', 'email', 'arrivee', 'depart', 'personnes', 'statut', 'demande');
        retourAdminReservation('Impossible de mettre à jour la réservation.', 'non', $retourEdition);
    }
}

$flash = $_SESSION['hotel_reservation_flash'] ?? null;
unset($_SESSION['hotel_reservation_flash']);
$selection = null;
$mode = '';
$saisie = [];
$reservations = [];
$page = 1;
$pages = 1;
$total = 0;
$statutDemande = $_GET['statut'] ?? '';
$filtreStatut = is_string($statutDemande) && isset($statuts[$statutDemande]) ? $statutDemande : '';
$paginationFiltre = $filtreStatut !== '' ? '&statut=' . rawurlencode($filtreStatut) : '';

if ($estAdmin) {
    $idModification = entierAdminReservation($_GET['modifier'] ?? null);
    $idSuppression = entierAdminReservation($_GET['supprimer'] ?? null);
    $idSelection = $idModification ?? $idSuppression;
    if ($idSelection !== null) {
        $mode = $idModification !== null ? 'modifier' : 'supprimer';
        $requete = $pdo->prepare(
            'SELECT r.*, c.numero FROM reservations r
             JOIN chambres c ON c.id = r.chambre_id WHERE r.id = :id'
        );
        $requete->execute(['id' => $idSelection]);
        $selection = $requete->fetch();
        if (!$selection) {
            $flash = ['message' => 'Réservation introuvable.', 'type' => 'non'];
        } else {
            $saisie = [
                'nom' => $selection['nom_client'], 'email' => $selection['email_client'],
                'arrivee' => $selection['date_arrivee'], 'depart' => $selection['date_depart'],
                'personnes' => $selection['nb_personnes'], 'statut' => $selection['statut'],
                'demande' => $selection['demande_speciale'] ?? '',
            ];
            $precedente = $_SESSION['hotel_reservation_saisie'] ?? [];
            if ($mode === 'modifier' && ($precedente['id'] ?? null) === $idSelection) {
                $saisie = array_replace($saisie, $precedente);
            }
        }
    }
    unset($_SESSION['hotel_reservation_saisie']);

    $conditionStatut = $filtreStatut !== '' ? ' WHERE r.statut = :statut' : '';
    $compteur = $pdo->prepare('SELECT COUNT(*) FROM reservations r' . $conditionStatut);
    if ($filtreStatut !== '') {
        $compteur->bindValue(':statut', $filtreStatut, PDO::PARAM_STR);
    }
    $compteur->execute();
    $total = (int) $compteur->fetchColumn();
    $taille = 10;
    $pages = max(1, (int) ceil($total / $taille));
    $page = min(entierAdminReservation($_GET['page'] ?? null) ?? 1, $pages);

    $requete = $pdo->prepare(
        'SELECT r.id, r.nom_client, r.date_arrivee, r.date_depart, r.statut,
                c.numero, t.nom AS type_chambre,
                DATEDIFF(r.date_depart,r.date_arrivee) AS nuits,
                r.tarif_nuit_applique AS prix_nuit,
                DATEDIFF(r.date_depart,r.date_arrivee) * r.tarif_nuit_applique AS total
         FROM reservations r
         JOIN chambres c ON c.id = r.chambre_id
         JOIN types_chambres t ON t.id = c.type_chambre_id'
        . $conditionStatut . ' ORDER BY r.id DESC LIMIT :limite OFFSET :debut'
    );
    if ($filtreStatut !== '') {
        $requete->bindValue(':statut', $filtreStatut, PDO::PARAM_STR);
    }
    $requete->bindValue(':limite', $taille, PDO::PARAM_INT);
    $requete->bindValue(':debut', ($page - 1) * $taille, PDO::PARAM_INT);
    $requete->execute();
    $reservations = $requete->fetchAll();
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Réservations - Administration Royal Azur Hotel</title>
    <link href="style-admin.css?v=3" rel="stylesheet">
    <style>
        .form-admin label { display: block; margin-top: .8rem; }
        .form-admin input:not([type=hidden]), .form-admin select, .form-admin textarea {
            display: block; box-sizing: border-box; width: 100%; max-width: 32rem;
            margin-top: .35rem; padding: .6rem; border: 1px solid #aaa; border-radius: .4rem;
        }
        .form-admin .outils, .panneau .outils { margin-top: 1rem; }
        .actions-reservation { display: flex; flex-wrap: wrap; gap: .4rem; }
        .actions-reservation .bouton { padding: .45rem .65rem; }
        .notification-admin { margin-bottom: 1rem; }
        .filtre-reservations { margin-bottom: 1rem; }
    </style>
</head>
<body>
<div class="admin-layout">
    <aside class="sidebar">
        <div class="brand">
            <div class="couronne">♛</div>
            <h1>ROYAL AZUR<br>HOTEL</h1>
            <p>Espace administrateur</p>
        </div>
        <?php if ($estAdmin): ?>
            <nav aria-label="Menu administration">
                <a href="index.php"><span class="icone">⌂</span> Tableau de bord</a>
                <a class="active" href="reservations.php"><span class="icone">▦</span> Réservations</a>
                <a href="chambres.php"><span class="icone">▰</span> Chambres</a>
                <a href="clients.php"><span class="icone">♙</span> Clients</a>
                <a href="messages.php"><span class="icone">✉</span> Messages</a>
                <a href="statistiques.php"><span class="icone">▥</span> Statistiques</a>
                <a href="parametres.php"><span class="icone">⚙</span> Paramètres</a>
            </nav>
        <?php endif; ?>
        <a class="retour" href="../index.php">↩ Retour au site public</a>
    </aside>
    <div class="contenu">
        <header class="topbar">
            <h2>Réservations</h2>
            <div class="profil"><span class="avatar">A</span> Administrateur</div>
        </header>
        <main class="interieur">
            <?php if ($flash): ?>
                <p class="notification-admin statut <?= $flash['type'] === 'non' ? 'non' : 'ok' ?>"
                    role="<?= $flash['type'] === 'non' ? 'alert' : 'status' ?>"><?= eAdminReservation($flash['message']) ?></p>
            <?php endif; ?>

            <?php if (!$estAdmin): ?>
                <section class="panneau">
                    <h3>Connexion administrateur</h3>
                    <p>Connectez-vous pour consulter et gérer les réservations.</p>
                    <form method="post" action="reservations.php" class="form-admin">
                        <input type="hidden" name="csrf" value="<?= eAdminReservation($jetonSession) ?>">
                        <input type="hidden" name="action" value="connexion">
                        <label for="email-admin">Adresse e-mail</label>
                        <input id="email-admin" name="email" type="email" maxlength="254" autocomplete="username" required>
                        <label for="mot-de-passe">Mot de passe</label>
                        <input id="mot-de-passe" name="mot_de_passe" type="password" autocomplete="current-password" required>
                        <div class="outils"><button class="bouton" type="submit">Se connecter</button></div>
                    </form>
                </section>
            <?php else: ?>
                <p class="soustitre">Consultez les demandes de séjour et leurs statuts.</p>
                <div class="outils">
                    <a class="bouton" href="../reservation.php">+ Ouvrir le formulaire de réservation</a>
                    <a class="bouton secondaire" href="index.php">Retour au tableau de bord</a>
                    <form method="post" action="reservations.php">
                        <input type="hidden" name="csrf" value="<?= eAdminReservation($jetonSession) ?>">
                        <input type="hidden" name="action" value="deconnexion">
                        <button class="bouton secondaire" type="submit">Se déconnecter</button>
                    </form>
                </div>

                <?php if ($selection && $mode === 'modifier'): ?>
                    <section class="panneau">
                        <h3>Modifier la réservation n° <?= (int) $selection['id'] ?></h3>
                        <p>Chambre attribuée : <?= eAdminReservation($selection['numero']) ?></p>
                        <form method="post" action="reservations.php" class="form-admin">
                            <input type="hidden" name="csrf" value="<?= eAdminReservation($jetonSession) ?>">
                            <input type="hidden" name="action" value="modifier">
                            <input type="hidden" name="id" value="<?= (int) $selection['id'] ?>">
                            <label for="nom">Nom du client</label>
                            <input id="nom" name="nom" maxlength="100" value="<?= eAdminReservation((string) $saisie['nom']) ?>" required>
                            <label for="email">Adresse e-mail</label>
                            <input id="email" name="email" type="email" maxlength="254" value="<?= eAdminReservation((string) $saisie['email']) ?>" required>
                            <label for="arrivee">Arrivée</label>
                            <input id="arrivee" name="arrivee" type="date" value="<?= eAdminReservation((string) $saisie['arrivee']) ?>" required>
                            <label for="depart">Départ</label>
                            <input id="depart" name="depart" type="date" value="<?= eAdminReservation((string) $saisie['depart']) ?>" required>
                            <label for="personnes">Nombre de personnes</label>
                            <input id="personnes" name="personnes" type="number" min="1" max="4" value="<?= eAdminReservation((string) $saisie['personnes']) ?>" required>
                            <label for="statut">Statut</label>
                            <select id="statut" name="statut" required>
                                <?php foreach ($statuts as $cle => $statut): ?>
                                    <option value="<?= eAdminReservation($cle) ?>"<?= $saisie['statut'] === $cle ? ' selected' : '' ?>><?= eAdminReservation($statut[0]) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <label for="demande">Demande spéciale</label>
                            <textarea id="demande" name="demande" maxlength="1000"><?= eAdminReservation((string) $saisie['demande']) ?></textarea>
                            <div class="outils">
                                <button class="bouton" type="submit">Enregistrer</button>
                                <a class="bouton secondaire" href="reservations.php">Retour sans enregistrer</a>
                            </div>
                        </form>
                    </section>
                <?php elseif ($selection && $mode === 'supprimer'): ?>
                    <section class="panneau">
                        <h3>Supprimer la réservation n° <?= (int) $selection['id'] ?> ?</h3>
                        <p>Client : <?= eAdminReservation($selection['nom_client']) ?>. Cette suppression est définitive.</p>
                        <form method="post" action="reservations.php" class="outils">
                            <input type="hidden" name="csrf" value="<?= eAdminReservation($jetonSession) ?>">
                            <input type="hidden" name="action" value="supprimer">
                            <input type="hidden" name="id" value="<?= (int) $selection['id'] ?>">
                            <button class="bouton" type="submit">Confirmer la suppression</button>
                            <a class="bouton secondaire" href="reservations.php">Retour sans supprimer</a>
                        </form>
                    </section>
                <?php endif; ?>

                <section class="panneau">
                    <h3>Liste des réservations (<?= $total ?>)</h3>
                    <form method="get" action="reservations.php" class="outils filtre-reservations" aria-label="Filtrer les réservations">
                        <label for="filtre-statut">Statut</label>
                        <select id="filtre-statut" name="statut">
                            <option value="">Toutes</option>
                            <?php foreach (['en_attente' => 'En attente', 'confirmee' => 'Confirmées', 'annulee' => 'Annulées'] as $cle => $libelle): ?>
                                <option value="<?= eAdminReservation($cle) ?>"<?= $filtreStatut === $cle ? ' selected' : '' ?>><?= eAdminReservation($libelle) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button class="bouton secondaire" type="submit">Filtrer</button>
                    </form>
                    <div class="table-scroll">
                        <table>
                            <thead>
                                <tr><th>N°</th><th>Client</th><th>Chambre</th><th>Arrivée</th><th>Avant l’arrivée</th><th>Départ</th><th>Nuits</th><th>Tarif / nuit</th><th>À régler</th><th>Statut</th><th>Actions</th></tr>
                            </thead>
                            <tbody>
                                <?php if (!$reservations): ?>
                                    <tr><td colspan="11"><?= $filtreStatut === '' ? 'Aucune réservation enregistrée.' : 'Aucune réservation avec ce statut.' ?></td></tr>
                                <?php endif; ?>
                                <?php foreach ($reservations as $reservation): ?>
                                    <?php
                                    $badge = $statuts[$reservation['statut']] ?? ['Inconnu', ''];
                                    $delai = delaiAvantArrivee($reservation['date_arrivee'], $reservation['statut'], $aujourdhui);
                                    ?>
                                    <tr>
                                        <td>R<?= str_pad((string) $reservation['id'], 3, '0', STR_PAD_LEFT) ?></td>
                                        <td><?= eAdminReservation($reservation['nom_client']) ?></td>
                                        <td><?= eAdminReservation($reservation['type_chambre']) ?> · <?= eAdminReservation($reservation['numero']) ?></td>
                                        <td><?= eAdminReservation(dateAfficheeReservation($reservation['date_arrivee'])) ?></td>
                                        <td>
                                            <?php if ($delai === 'En retard'): ?>
                                                <span class="statut non">En retard</span>
                                            <?php else: ?>
                                                <?= eAdminReservation($delai) ?>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= eAdminReservation(dateAfficheeReservation($reservation['date_depart'])) ?></td>
                                        <td><?= (int) $reservation['nuits'] ?></td>
                                        <td><?= $reservation['prix_nuit'] !== null ? e(prix($reservation['prix_nuit'])) : '—' ?></td>
                                        <td><?= $reservation['statut'] === 'annulee' ? '—' : ($reservation['total'] !== null ? e(prix($reservation['total'])) : '—') ?></td>
                                        <td><span class="statut <?= eAdminReservation($badge[1]) ?>"><?= eAdminReservation($badge[0]) ?></span></td>
                                        <td><div class="actions-reservation">
                                            <a class="bouton secondaire" href="?modifier=<?= (int) $reservation['id'] ?>">Modifier</a>
                                            <a class="bouton secondaire" href="?supprimer=<?= (int) $reservation['id'] ?>">Supprimer</a>
                                        </div></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <nav class="outils" aria-label="Pagination des réservations">
                        <?php if ($page > 1): ?>
                            <a class="bouton secondaire" href="?page=<?= $page - 1 ?><?= eAdminReservation($paginationFiltre) ?>">Page précédente</a>
                        <?php endif; ?>
                        <span>Page <?= $page ?> sur <?= $pages ?></span>
                        <?php if ($page < $pages): ?>
                            <a class="bouton secondaire" href="?page=<?= $page + 1 ?><?= eAdminReservation($paginationFiltre) ?>">Page suivante</a>
                        <?php endif; ?>
                    </nav>
                </section>
                <p class="note-bas">Les réservations sont chargées depuis la base de données.</p>
            <?php endif; ?>
        </main>
    </div>
</div>
</body>
</html>
