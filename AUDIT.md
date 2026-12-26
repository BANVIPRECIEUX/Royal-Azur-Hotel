# Audit sécurité et contrôle de rendu

## Mesures appliquées
- Connexion centralisée avec PDO et requêtes préparées pour les accès côté PHP ; valeurs de pagination liées en entiers.
- Contrôle serveur des identifiants, dates réelles, capacité, champs requis et statut de réservation. Les valeurs saisies sont échappées à l’affichage.
- Jetons CSRF pour les formulaires qui écrivent ou changent l’état ; suppression d’une réservation après confirmation, uniquement par POST.
- Compte admin vérifié en base, protection des pages administratives, régénération de session à la connexion et cookie HttpOnly/SameSite. Inscription publique avec rôle client imposé.
- Mots de passe hachés avec bcrypt / password_hash et vérifiés avec password_verify.
- Verrou transactionnel par type pour l’attribution et la revalidation des séjours. Un départ le jour d’une nouvelle arrivée ne constitue pas un chevauchement. Les demandes en attente et confirmées bloquent la disponibilité ; les annulations ne la bloquent pas.
- Aucun paiement ni envoi d’e-mail. Les anciens liens HTML administratifs redirigent vers les pages PHP protégées.

## Contrôles à refaire sur XAMPP
1. Importer sql/base.sql dans une base vide. Vérifier 5 tables, 10 réservations et le compte admin.
2. Vérifier la recherche, une réservation acceptée, puis une réservation Standard identique refusée.
3. Vérifier la protection admin en visite anonyme ; se connecter, ouvrir la liste, modifier un statut, annuler une confirmation de suppression, puis supprimer une réservation jetable.
4. Créer un compte client fictif, réserver connecté, vérifier « Mon compte », se déconnecter. Tester une saisie de contact et son apparition dans « Messages ».
5. Avant le rendu : vérifier que le dépôt montre README.md, JOURNAL-IA.md, AUDIT.md, .gitignore et sql/base.sql. Ne pas publier de données personnelles ni de clés. Un membre remet le commentaire demandé sur Classroom.

## Limites
Livrable scolaire pour un serveur local. Retirer le compte de démonstration, donner des privilèges limités au compte SQL, activer HTTPS et prévoir des limites de tentatives de connexion avant une mise en ligne réelle. Les contenus de présentation et les paramètres en lecture seule ne sont pas un CMS.

## Contrôles exécutés sur le ZIP préparé
- 27 fichiers vérifiés avec le lint PHP 8.4 et analysés en syntaxe PHP 8.0.
- Import dans une base MariaDB 11.8 vide : 5 tables, 10 réservations, 4 chambres, 3 types, 1 admin. Les cinq SELECT du cours passent.
- La requête de disponibilité renvoie zéro chambre Standard sur un séjour qui chevauche une réservation, et une chambre si l’arrivée coïncide avec le départ.
- Le hash du compte admin correspond au mot de passe de démonstration avec password_verify. Le parcours HTTP complet du nouveau ZIP reste à vérifier dans XAMPP ; l’environnement de contrôle n’a pas permis de démarrer le serveur MariaDB en mode réseau.

La suppression des messages est également protégée par session admin, confirmation et jeton CSRF. Le compte de démonstration simplifié ne doit jamais rester actif sur un service en ligne.

## Mise à jour : 15 chambres et disponibilité en direct
- Nouvel import et migration relancée deux fois sur MariaDB : 5 chambres par type, dix demandes de démonstration et données locales de contrôle conservées.
- Parcours HTTP sur PHP 8.4 et MariaDB : connexion membre, cinq demandes Standard pour les mêmes dates, sixième refusée, premières dates de remplacement, historique client et filtre administrateur.
- Le ZIP ne remplace aucune donnée locale par lui-même. Base existante : importer seulement `sql/mise_a_jour.sql`. Rejouer le test dans XAMPP avant la présentation.
