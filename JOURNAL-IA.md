# Journal de bord IA — Royal Azur Hotel

Ce journal résume les échanges qui ont effectivement eu lieu. L’équipe peut le compléter avec les contributions et tests réellement effectués.

| Étape | Demande à l’IA | Réponse retenue ou ajustée | Vérification |
|---|---|---|---|
| Conception SQL | Adapter la séance 6 à un hôtel, avec des numéros non choisis par le client. | Séparer types et chambres physiques ; une réservation référence la chambre attribuée. | Quatre tables initiales créées localement ; trois types et quatre chambres insérés. |
| Données et admin | Préparer dix lignes de test et le compte admin demandé. | Données fictives ; hachage du mot de passe avant stockage. Le placeholder inséré lors d’un premier essai a été remplacé dans la base locale. | phpMyAdmin a affiché dix insertions et une ligne mise à jour pour l’admin. |
| Réservation | Conserver le design et éviter les modifications fragmentées. | Formulaire complet, choix du type, validation serveur, protection CSRF, requêtes préparées, transaction et redirection. | La demande n° 11 a été enregistrée sur la version intermédiaire XAMPP. |
| Assemblage | Assembler le dossier actuel en un seul ZIP. | Séparation de la réservation publique et de l’admin, ajout du compte client, du catalogue dynamique, du contact et des écrans de suivi. | Voir AUDIT.md pour les contrôles de la copie livrée et les tests à rejouer dans XAMPP. |

### Récapitulatif et prix
À la demande de l’équipe, ajout d’un récapitulatif avant validation : JavaScript affiche le type, les dates, les nuits et le montant en DH. PHP reprend le tarif dans la base et le sauvegarde sur la réservation, sans faire confiance au calcul du navigateur. Le montant est à régler à l’hôtel ; aucune transaction n’est enregistrée.

### Derniers ajustements
À la demande de l’équipe, passage à dix réservations par page, ajout de la suppression confirmée des messages et mise à jour du compte local de démonstration. Les changements ont été vérifiés avec des données de test, sans supprimer de message sur la base de l’équipe.

### Disponibilité et espace client
L’équipe a choisi cinq chambres physiques par type, des disponibilités visibles dès la sélection des dates et un encadré rouge en cas de refus. PHP utilise la même règle pour afficher les places et attribuer une chambre à la validation. JavaScript rafraîchit l’affichage sans recharger la page. Le compte client affiche le profil et les séjours ; l’administration filtre les demandes et signale celles en retard, sans annulation automatique.
