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
