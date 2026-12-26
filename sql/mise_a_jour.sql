-- Sélectionner hotel_royal_azur dans phpMyAdmin avant l'import.
-- Mise à jour d'une base existante sous MariaDB/XAMPP : aucun DROP ni DELETE.
ALTER TABLE reservations
    ADD COLUMN IF NOT EXISTS tarif_nuit_applique DECIMAL(8,2) NULL AFTER nb_personnes;

-- Les anciennes réservations n'avaient pas de tarif sauvegardé.
-- On reprend le tarif de leur type au moment de cette mise à jour.
UPDATE reservations r
JOIN chambres c ON c.id = r.chambre_id
JOIN types_chambres t ON t.id = c.type_chambre_id
SET r.tarif_nuit_applique = t.tarif_nuit
WHERE r.tarif_nuit_applique IS NULL;

-- Renommer uniquement l’ancien compte de démonstration, si l’adresse cible est libre.
UPDATE utilisateurs ancien
LEFT JOIN utilisateurs nouveau ON nouveau.email = 'admin@royalazurhotel.ma'
SET ancien.email = 'admin@royalazurhotel.ma',
    ancien.mot_de_passe_hash = '$2y$12$J3QSby2S077tQCJ4PSmKgurFRyNgC9.avpHF7dl.0TsMwxulPAgqO'
WHERE ancien.email = 'admin@example.com'
    AND ancien.role = 'admin'
    AND nouveau.id IS NULL;

-- Ajouter les nouvelles chambres par numéro sans changer les chambres existantes.
INSERT INTO chambres (numero, type_chambre_id)
SELECT nouvelles.numero, t.id
FROM (
    SELECT '105' AS numero, 'Standard' AS type_nom
    UNION ALL SELECT '106', 'Standard'
    UNION ALL SELECT '107', 'Standard'
    UNION ALL SELECT '108', 'Standard'
    UNION ALL SELECT '109', 'Confort'
    UNION ALL SELECT '110', 'Confort'
    UNION ALL SELECT '111', 'Confort'
    UNION ALL SELECT '202', 'Suite Royale'
    UNION ALL SELECT '203', 'Suite Royale'
    UNION ALL SELECT '204', 'Suite Royale'
    UNION ALL SELECT '205', 'Suite Royale'
) nouvelles
JOIN types_chambres t ON t.nom = nouvelles.type_nom
LEFT JOIN chambres existante ON existante.numero = nouvelles.numero
WHERE existante.id IS NULL;

-- Insérer le compte client de démonstration sans modifier un compte déjà existant.
INSERT INTO utilisateurs (nom, email, mot_de_passe_hash, role)
SELECT 'Camille Démo', 'client@example.com', '$2y$12$m/zOk6wGKke.cAiChRnPQO8jHHhWsk7N.jyyrJ2QkvI9Sn4XVFG86', 'client'
WHERE NOT EXISTS (SELECT 1 FROM utilisateurs WHERE email = 'client@example.com');

-- Vérifier l'inventaire et les comptes de démonstration après l'import.
SELECT t.nom AS type_chambre, COUNT(c.id) AS nombre
FROM types_chambres t
LEFT JOIN chambres c ON c.type_chambre_id = t.id
GROUP BY t.id, t.nom
ORDER BY t.id;

SELECT email, role FROM utilisateurs
WHERE (email = 'admin@royalazurhotel.ma' AND role = 'admin')
   OR (email = 'client@example.com' AND role = 'client');
