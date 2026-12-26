<?php
require_once __DIR__ . '/fonctions.php';
require_once __DIR__ . '/connexion.php';

function catalogueChambres(PDO $pdo, ?string $arrivee = null, ?string $depart = null, int $personnes = 1): array
{
    $sql = 'SELECT t.id,t.nom,t.capacite,t.tarif_nuit,t.description,t.photo FROM types_chambres t';
    $parametres = [];
    if ($arrivee !== null && $depart !== null) {
        $sql .= " WHERE t.capacite >= :personnes AND EXISTS (
            SELECT 1 FROM chambres c WHERE c.type_chambre_id=t.id
            AND NOT EXISTS (SELECT 1 FROM reservations r
                WHERE r.chambre_id=c.id AND r.statut IN ('en_attente','confirmee')
                AND r.date_arrivee < :depart AND r.date_depart > :arrivee)
        )";
        $parametres = ['personnes'=>$personnes,'arrivee'=>$arrivee,'depart'=>$depart];
    }
    $requete = $pdo->prepare($sql . ' ORDER BY t.tarif_nuit,t.nom');
    $requete->execute($parametres);
    return $requete->fetchAll();
}

function lienReservationCatalogue(int $id, string $arrivee = '', string $depart = '', int $personnes = 1): string
{
    return 'reservation.php?' . http_build_query([
        'chambre'=>$id,'arrivee'=>$arrivee,'depart'=>$depart,'personnes'=>$personnes,
    ]);
}
