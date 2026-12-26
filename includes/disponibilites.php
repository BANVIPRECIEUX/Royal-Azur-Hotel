<?php

function dateReservationValide(string $date): bool
{
    return preg_match('/^([0-9]{4})-([0-9]{2})-([0-9]{2})$/D', $date, $m) === 1
        && checkdate((int) $m[2], (int) $m[3], (int) $m[1]);
}

function dateHotel(): DateTimeImmutable
{
    return new DateTimeImmutable('today', new DateTimeZone('Africa/Casablanca'));
}

// Le jour du départ, la chambre peut être réservée de nouveau.
function chambresDisponibles(PDO $pdo, string $arrivee, string $depart, ?int $type = null): array
{
    $sql = "SELECT c.id, c.type_chambre_id FROM chambres c
            WHERE NOT EXISTS (
                SELECT 1 FROM reservations r
                WHERE r.chambre_id = c.id
                  AND r.statut IN ('en_attente', 'confirmee')
                  AND r.date_arrivee < :depart
                  AND r.date_depart > :arrivee
            )";
    $parametres = ['arrivee' => $arrivee, 'depart' => $depart];
    if ($type !== null) {
        $sql .= ' AND c.type_chambre_id = :type';
        $parametres['type'] = $type;
    }
    $requete = $pdo->prepare($sql . ' ORDER BY c.numero');
    $requete->execute($parametres);
    return $requete->fetchAll();
}

function compterChambresDisponibles(PDO $pdo, string $arrivee, string $depart): array
{
    $libres = [];
    foreach (chambresDisponibles($pdo, $arrivee, $depart) as $chambre) {
        $type = (int) $chambre['type_chambre_id'];
        $libres[$type] = ($libres[$type] ?? 0) + 1;
    }
    return $libres;
}
