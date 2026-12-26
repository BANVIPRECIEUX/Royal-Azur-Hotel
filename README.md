# Royal Azur Hotel

## Présentation du projet
Royal Azur Hotel permet à un client de choisir un type de chambre et des dates de séjour, sans paiement en ligne. Le site vérifie les disponibilités et attribue une chambre libre du type demandé. L’administrateur peut consulter et gérer les réservations.

## Installation sur XAMPP (Windows)
1. Décompresser l’archive et placer le dossier `hotel_php` dans `C:\xampp\htdocs\DevWeb`. Si le dossier `hotel_php` existe déjà, sauvegarder d’abord sa copie. Si c’est le dépôt local Git, copier le contenu de l’archive dedans sans toucher à `.git`.
2. Démarrer **Apache** et **MySQL**. Dans [phpMyAdmin](http://localhost/phpmyadmin/), créer une base **vide** nommée `hotel_royal_azur`, avec l’interclassement `utf8mb4_unicode_ci`. Sélectionner cette base, cliquer sur **Importer** et choisir `hotel_php/sql/base.sql`. Importer une seule fois. Le fichier ne supprime aucune base. La base du projet précédente `royal_azur_hotel` reste intacte.
3. Ouvrir [l’accueil](http://localhost/DevWeb/hotel_php/) ou [les réservations de l’administration](http://localhost/DevWeb/hotel_php/admin/reservations.php).
4. Dans le cadre du test local uniquement, le compte admin fictif est `admin@example.com` et le mot de passe est `Azur-Admin-Test!2027`. Ce compte ne doit pas être conservé sur un serveur public. Son mot de passe n’est pas stocké en clair dans MySQL.
5. Si XAMPP n’utilise pas la configuration locale habituelle (port 3306, utilisateur root sans mot de passe), adapter l’environnement Apache avec `AZUR_DB_HOST`, `AZUR_DB_PORT`, `AZUR_DB_NAME`, `AZUR_DB_USER` et `AZUR_DB_PASSWORD`. Ne pas publier d’identifiants réels.

## Fonctionnalités
- Catalogue dynamique et recherche par dates et capacité ; réservation sans paiement avec contrôle de disponibilité et attribution d’une chambre physique.
- Inscription, connexion et déconnexion client ; historique des réservations effectuées en étant connecté. Une réservation reste possible sans compte.
- Administration protégée par session : ajout via le formulaire de réservation, liste paginée, modification et suppression confirmée en POST. Tableau de bord, chambres, clients, messages et statistiques lisent la base.
- Formulaire de contact validé et enregistré, sans envoi d’e-mail externe. Les pages de présentation restent des pages éditoriales et les paramètres sont en lecture seule.

## Structure et démonstration
- `includes/` : connexion PDO, sessions, fonctions et gabarits partagés, traitements des formulaires.
- `sql/base.sql` : structure, clés étrangères, trois types et quatre chambres, dix réservations fictives et un admin de démonstration.
- `sql/requetes.sql` : cinq requêtes de lecture du cours (liste, filtre, tri, recherche, statistique).
- Créer une demande « Standard », une personne, à des dates futures libres. Vérifier sa référence, puis se connecter à l’admin et la retrouver en tête de liste. Refaire la demande avec les mêmes dates : la seule chambre Standard doit être indisponible.
- Les réservations de départ sont des données de démonstration (prénoms et initiales, adresses @example.com). Elles ne représentent pas des séjours réels.

## Usage de l’IA
L’IA a aidé à adapter la maquette PHP, concevoir le modèle relationnel, intégrer les formulaires, la disponibilité et l’administration, et préparer les contrôles. Le choix du thème, les règles métier et le design de départ viennent du projet. La création de la base et le parcours de réservation ont été testés sur une version locale intermédiaire. Le journal distingue ces vérifications et celles à faire après installation de cette archive. Chaque membre doit relire et pouvoir expliquer le code présenté.
