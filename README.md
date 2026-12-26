# Royal Azur Hotel

## Présentation du projet

Royal Azur Hotel permet à un client de choisir un type de chambre et des dates de séjour, sans paiement en ligne. Le site vérifie les disponibilités et attribue une chambre libre du type demandé. L’administrateur peut consulter et gérer les réservations.

## Équipe

Dev Web, groupe B : Banvi Précieux Maëlan et Ahmad Ouédraogo.

## Installation sur XAMPP (Windows)

1. Décompresser l’archive et placer le dossier `hotel_php` dans `C:\xampp\htdocs\DevWeb`. Si le dossier `hotel_php` existe déjà, sauvegarder d’abord sa copie. Si c’est le dépôt local Git, copier le contenu de l’archive dedans sans toucher à `.git`.
2. Démarrer **Apache** et **MySQL**. Dans [phpMyAdmin](http://localhost/phpmyadmin/), créer une base **vide** nommée `hotel_royal_azur`, avec l’interclassement `utf8mb4_unicode_ci`. Sélectionner cette base, cliquer sur **Importer** et choisir `hotel_php/sql/base.sql`. Importer une seule fois. Le fichier ne supprime aucune base. La base du projet précédente `royal_azur_hotel` reste intacte.
3. Ouvrir [l’accueil](http://localhost/DevWeb/hotel_php/) ou [les réservations de l’administration](http://localhost/DevWeb/hotel_php/admin/reservations.php).
4. Pour les essais, utiliser l’un des comptes de démonstration ci-dessous.
5. Si XAMPP n’utilise pas la configuration locale habituelle (port 3306, utilisateur root sans mot de passe), adapter l’environnement Apache avec `AZUR_DB_HOST`, `AZUR_DB_PORT`, `AZUR_DB_NAME`, `AZUR_DB_USER` et `AZUR_DB_PASSWORD`. Ne pas publier d’identifiants réels.

### Comptes de démonstration (installation locale uniquement)

| Rôle           | Adresse                   | Mot de passe | Point d’entrée                                                             |
| -------------- | ------------------------- | ------------ | -------------------------------------------------------------------------- |
| Membre         | `client@example.com`      | `client2026` | [Mon compte](http://localhost/DevWeb/hotel_php/compte.php)                 |
| Administrateur | `admin@royalazurhotel.ma` | `admin2026`  | [Administration](http://localhost/DevWeb/hotel_php/admin/reservations.php) |

Ces adresses servent d’identifiants, pas d’adresses de contact. Les mots de passe sont stockés sous forme de hachage dans la base. Ne pas conserver ces comptes de démonstration sur un serveur public.

### Mise à jour d’une base existante

Dans phpMyAdmin, sélectionner `hotel_royal_azur` et importer **seulement** `sql/mise_a_jour.sql`. Ne pas réimporter `sql/base.sql`. La mise à jour ajoute les chambres manquantes et le compte membre de démonstration sans effacer les réservations, les messages ou les comptes existants. Elle renomme uniquement l’ancien compte admin de démonstration si la nouvelle adresse est libre.

## Fonctionnalités

- Catalogue dynamique et recherche par dates et capacité ; réservation sans paiement avec contrôle de disponibilité et attribution d’une chambre physique.
- Inscription, connexion et déconnexion client ; historique des réservations effectuées en étant connecté. Une réservation reste possible sans compte.
- Administration protégée par session : ajout via le formulaire de réservation, liste paginée par 10, modification et suppression confirmée en POST. Tableau de bord, chambres, clients, messages et statistiques lisent la base.
- Formulaire de contact validé et enregistré, sans envoi d’e-mail externe. Les messages peuvent être supprimés après confirmation dans l’administration. Les pages de présentation restent des pages éditoriales et les paramètres sont en lecture seule.

## Structure et démonstration

- `includes/` : connexion PDO, sessions, fonctions et gabarits partagés, traitements des formulaires.
- `sql/base.sql` : structure, clés étrangères, trois types et 15 chambres (5 Standard, 5 Confort, 5 Suites Royales), dix réservations fictives et deux comptes de démonstration.
- `sql/requetes.sql` : cinq requêtes de lecture du cours (liste, filtre, tri, recherche, statistique).
- Se connecter comme membre et créer une demande Standard à des dates futures libres. Vérifier la référence, le statut « En attente » et la présence de la demande dans « Mes réservations ». Se connecter ensuite comme administrateur et la retrouver dans la liste. Après cinq demandes Standard pour le même séjour initialement libre, la sixième doit être refusée ; le choix d’un autre type ou d’autres dates reste possible.
- Les réservations de départ sont des données de démonstration (prénoms et initiales, adresses @example.com). Elles ne représentent pas des séjours réels.

## Usage de l’IA

Nous sommes partis d’une maquette existante. Nous avons défini le fonctionnement de la réservation : le client choisit un type de chambre et des dates, puis l’hôtel attribue une chambre libre et confirme la demande. Nous avons aussi installé la base dans phpMyAdmin et testé le formulaire sur XAMPP.

L’IA nous a aidés à améliorer la maquette de départ en ajoutant l’affichage des tarifs en DH, des chambres disponibles et des messages d’erreur. Elle nous a aussi aidés à écrire et à vérifier le code PHP et SQL de la réservation et de l’administration. Le détail figure dans `JOURNAL-IA.md`.

### Tarifs et récapitulatif

Les tarifs de démonstration sont en DH. Le formulaire affiche le nombre de nuits et le montant à régler à l’hôtel avant validation. Le tarif retenu est enregistré à la réservation ; aucune transaction n’est effectuée.
