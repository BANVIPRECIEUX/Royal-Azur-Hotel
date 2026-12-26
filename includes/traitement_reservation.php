<?php

require_once __DIR__ . '/session.php';
require_once __DIR__ . '/fonctions.php';
require_once __DIR__ . '/disponibilites.php';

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
    $aujourdhui = dateHotel()->format('Y-m-d');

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
                'SELECT capacite, tarif_nuit FROM types_chambres WHERE id = :type FOR UPDATE'
            );
            $requeteType->execute(['type' => $typeId]);
            $type = $requeteType->fetch();

            if ($type === false || $personnes > (int) $type['capacite']) {
                throw new DomainException('Ce type de chambre ne convient pas au nombre de personnes.');
            }

            $libres = chambresDisponibles($pdo, $arrivee, $depart, $typeId);
            $chambreId = $libres[0]['id'] ?? false;

            if ($chambreId === false) {
                throw new DomainException('Aucune chambre de ce type n’est disponible pour ces dates.');
            }

            $insertion = $pdo->prepare(
                'INSERT INTO reservations
                    (chambre_id, utilisateur_id, nom_client, email_client, date_arrivee,
                     date_depart, nb_personnes, tarif_nuit_applique, demande_speciale)
                 VALUES (:chambre, :utilisateur, :nom, :email, :arrivee, :depart, :personnes, :tarif, :demande)'
            );
            $insertion->execute([
                'chambre' => $chambreId,
                'utilisateur' => $_SESSION['hotel_client_id'] ?? null,
                'nom' => $valeurs['nom'],
                'email' => $valeurs['email'],
                'arrivee' => $arrivee,
                'depart' => $depart,
                'personnes' => $personnes,
                'tarif' => $type['tarif_nuit'],
                'demande' => $valeurs['demande'] === '' ? null : $valeurs['demande'],
            ]);

            $reference = $pdo->lastInsertId();
            $pdo->commit();

            $nuits = (new DateTimeImmutable($arrivee))->diff(new DateTimeImmutable($depart))->days;
            $total = $nuits * (float) $type['tarif_nuit'];
            $_SESSION['confirmation_reservation'] = 'Référence : ' . $reference
                . '. Statut : En attente de confirmation. Montant à régler à l’hôtel : ' . prix($total) . '.';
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
