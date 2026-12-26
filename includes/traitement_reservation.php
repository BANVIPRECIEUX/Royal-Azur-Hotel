<?php

require_once __DIR__ . '/session.php';

$_SESSION['csrf_reservation'] ??= bin2hex(random_bytes(32));
$confirmation = $_SESSION['confirmation_reservation'] ?? '';
unset($_SESSION['confirmation_reservation']);

$valeurs = [
    'chambre' => '',
    'arrivee' => '',
    'depart' => '',
    'personnes' => '1',
    'nom' => '',
    'email' => '',
    'demande' => '',
];
$erreur = '';

function eReservation(string $texte): string
{
    return htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
}

function dateReservationValide(string $date): bool
{
    if (!preg_match('/^([0-9]{4})-([0-9]{2})-([0-9]{2})$/D', $date, $m)) {
        return false;
    }

    return checkdate((int) $m[2], (int) $m[3], (int) $m[1]);
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    foreach (['chambre', 'arrivee', 'depart', 'personnes'] as $cle) {
        if (isset($_GET[$cle]) && is_string($_GET[$cle])) {
            $valeurs[$cle] = $_GET[$cle];
        }
    }
    if (!empty($_SESSION['hotel_client_id'])) {
        $valeurs['nom'] = $_SESSION['hotel_client_nom'] ?? '';
        $valeurs['email'] = $_SESSION['hotel_client_email'] ?? '';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($valeurs as $champ => $defaut) {
        $saisie = $_POST[$champ] ?? '';
        $valeurs[$champ] = is_string($saisie) ? trim($saisie) : '';
    }

    $jeton = $_POST['csrf'] ?? '';
    $typeId = filter_var($valeurs['chambre'], FILTER_VALIDATE_INT);
    $personnes = filter_var($valeurs['personnes'], FILTER_VALIDATE_INT);
    $arrivee = $valeurs['arrivee'];
    $depart = $valeurs['depart'];
    $aujourdhui = (new DateTimeImmutable('now', new DateTimeZone('Africa/Casablanca')))
        ->format('Y-m-d');

    if (!is_string($jeton) || !hash_equals($_SESSION['csrf_reservation'], $jeton)) {
        $erreur = 'Le formulaire a expiré. Actualisez la page et réessayez.';
    } elseif (
        $typeId === false || $typeId < 1 || $personnes === false
        || $personnes < 1 || $personnes > 4
    ) {
        $erreur = 'Choisissez un type de chambre et un nombre de personnes valides.';
    } elseif (
        !dateReservationValide($arrivee) || !dateReservationValide($depart)
        || $arrivee < $aujourdhui || $depart <= $arrivee
    ) {
        $erreur = 'Choisissez une arrivée à partir d’aujourd’hui et un départ après l’arrivée.';
    } elseif (
        $valeurs['nom'] === '' || mb_strlen($valeurs['nom']) > 100
        || strlen($valeurs['email']) > 254
        || !filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)
        || mb_strlen($valeurs['demande']) > 1000
    ) {
        $erreur = 'Vérifiez le nom, l’adresse e-mail et la longueur de la demande spéciale.';
    }

    if ($erreur === '') {
        try {
            $pdo->beginTransaction();

            // Traiter une demande à la fois pour un même type de chambre.
            $requeteType = $pdo->prepare(
                'SELECT capacite FROM types_chambres WHERE id = :type FOR UPDATE'
            );
            $requeteType->execute(['type' => $typeId]);
            $capacite = $requeteType->fetchColumn();

            if ($capacite === false || $personnes > (int) $capacite) {
                throw new DomainException('Ce type de chambre ne convient pas au nombre de personnes.');
            }

            // Une chambre est libre si aucune réservation active ne chevauche le séjour.
            $requeteChambre = $pdo->prepare(
                "SELECT c.id FROM chambres c
                 WHERE c.type_chambre_id = :type
                 AND NOT EXISTS (
                     SELECT 1 FROM reservations r
                     WHERE r.chambre_id = c.id
                       AND r.statut IN ('en_attente', 'confirmee')
                       AND r.date_arrivee < :depart
                       AND r.date_depart > :arrivee
                 )
                 ORDER BY c.numero
                 LIMIT 1"
            );
            $requeteChambre->execute([
                'type' => $typeId,
                'depart' => $depart,
                'arrivee' => $arrivee,
            ]);
            $chambreId = $requeteChambre->fetchColumn();

            if ($chambreId === false) {
                throw new DomainException('Aucune chambre de ce type n’est disponible pour ces dates.');
            }

            $insertion = $pdo->prepare(
                'INSERT INTO reservations
                    (chambre_id, utilisateur_id, nom_client, email_client, date_arrivee,
                     date_depart, nb_personnes, demande_speciale)
                 VALUES (:chambre, :utilisateur, :nom, :email, :arrivee, :depart, :personnes, :demande)'
            );
            $insertion->execute([
                'chambre' => $chambreId,
                'utilisateur' => $_SESSION['hotel_client_id'] ?? null,
                'nom' => $valeurs['nom'],
                'email' => $valeurs['email'],
                'arrivee' => $arrivee,
                'depart' => $depart,
                'personnes' => $personnes,
                'demande' => $valeurs['demande'] === '' ? null : $valeurs['demande'],
            ]);

            $reference = $pdo->lastInsertId();
            $pdo->commit();

            $_SESSION['confirmation_reservation'] = 'Demande enregistrée. Référence : ' . $reference;
            header('Location: reservation.php', true, 303);
            exit;
        } catch (DomainException $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $erreur = $exception->getMessage();
        } catch (PDOException $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log($exception->getMessage());
            $erreur = 'Impossible d’enregistrer la demande. Réessayez.';
        }
    }
}
