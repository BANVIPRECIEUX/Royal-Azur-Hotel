-- Séance 6 : cinq exemples de SELECT. Choisir la base dans phpMyAdmin avant de lancer.

-- 1. Liste : réservations avec leur numéro de chambre.
SELECT r.id, r.nom_client, c.numero, r.statut
FROM reservations r JOIN chambres c ON c.id = r.chambre_id
ORDER BY r.id DESC;

-- 2. Filtre : réservations en attente.
SELECT id, nom_client, date_arrivee
FROM reservations WHERE statut = 'en_attente' ORDER BY date_arrivee;

-- 3. Tri : types de chambres du moins cher au plus cher.
SELECT nom, capacite, tarif_nuit FROM types_chambres ORDER BY tarif_nuit, nom;

-- 4. Recherche : retrouver un nom de démonstration.
SELECT id, nom_client, email_client FROM reservations WHERE nom_client LIKE '%Arlette%';

-- 5. Statistique : nombre de réservations par type.
SELECT t.nom, COUNT(r.id) AS total
FROM types_chambres t LEFT JOIN chambres c ON c.type_chambre_id = t.id
LEFT JOIN reservations r ON r.chambre_id = c.id
GROUP BY t.id, t.nom ORDER BY total DESC, t.nom;
