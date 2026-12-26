# Journal de bord IA — Royal Azur Hotel

Ce journal résume les échanges qui ont effectivement eu lieu. L’équipe peut le compléter avec les contributions et tests réellement effectués.

| Étape | Demande à l’IA | Réponse retenue ou ajustée | Vérification |
|---|---|---|---|
| Conception SQL | Adapter la séance 6 à un hôtel, avec des numéros non choisis par le client. | Séparer types et chambres physiques ; une réservation référence la chambre attribuée. | Quatre tables initiales créées localement ; trois types et quatre chambres insérés. |
| Données et admin | Préparer dix lignes de test et le compte admin demandé. | Données fictives ; hachage du mot de passe avant stockage. Le placeholder inséré lors d’un premier essai a été remplacé dans la base locale. | phpMyAdmin a affiché dix insertions et une ligne mise à jour pour l’admin. |
| Réservation | Conserver le design et éviter les modifications fragmentées. | Formulaire complet, choix du type, validation serveur, protection CSRF, requêtes préparées, transaction et redirection. | La demande n° 11 a été enregistrée sur la version intermédiaire XAMPP. |
| Assemblage | Assembler le dossier actuel en un seul ZIP. | Séparation de la réservation publique et de l’admin, ajout du compte client, du catalogue dynamique, du contact et des écrans de suivi. | Voir AUDIT.md pour les contrôles de la copie livrée et les tests à rejouer dans XAMPP. |
