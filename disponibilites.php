<?php

require_once __DIR__ . '/includes/disponibilites.php';
header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store');

$arrivee = $_GET['arrivee'] ?? '';
$depart = $_GET['depart'] ?? '';
if (!is_string($arrivee) || !is_string($depart)
    || !dateReservationValide($arrivee) || !dateReservationValide($depart)
    || $arrivee < dateHotel()->format('Y-m-d') || $depart <= $arrivee) {
    http_response_code(400);
    echo json_encode(['message' => 'Vérifiez les dates du séjour.']);
    exit;
}

try {
    require __DIR__ . '/includes/connexion.php';
    $libres = compterChambresDisponibles($pdo, $arrivee, $depart);
    $types = $pdo->query('SELECT id FROM types_chambres')->fetchAll(PDO::FETCH_COLUMN);
    $typesComplets = array_diff(array_map('intval', $types), array_keys($libres));
    $prochainesDates = [];
    if ($typesComplets) {
        $debut = new DateTimeImmutable($arrivee);
        $fin = new DateTimeImmutable($depart);
        // Chercher un séjour de même durée dans les 14 jours suivant la date demandée.
        for ($jour = 1; $jour <= 14 && $typesComplets; $jour++) {
            $debut = $debut->modify('+1 day');
            $fin = $fin->modify('+1 day');
            if (strlen($fin->format('Y')) !== 4) {
                break;
            }
            $prochainDebut = $debut->format('Y-m-d');
            $prochaineFin = $fin->format('Y-m-d');
            $autresDisponibilites = compterChambresDisponibles($pdo, $prochainDebut, $prochaineFin);
            foreach ($typesComplets as $index => $type) {
                if (!empty($autresDisponibilites[$type])) {
                    $prochainesDates[$type] = ['arrivee' => $prochainDebut, 'depart' => $prochaineFin];
                    unset($typesComplets[$index]);
                }
            }
        }
    }
    echo json_encode(['libres' => (object) $libres, 'prochainesDates' => (object) $prochainesDates]);
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    http_response_code(503);
    echo json_encode(['message' => 'Disponibilité momentanément indisponible.']);
}
