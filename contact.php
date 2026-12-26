<?php require __DIR__ . '/includes/traitement_contact.php'; ?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>
        Royal Azur Hotel - Contact
    </title>
    <link href="css/style.css?v=3" rel="stylesheet" />
    <link rel="stylesheet" href="css/compte.css?v=1">
</head>

<body>
    <?php require __DIR__ . '/includes/header.php'; ?>
    <main>
        <section class="titre-page">
            <h2>
                Contactez-nous
            </h2>
            <p>
                Notre équipe reste à votre écoute pour répondre à vos questions.
            </p>
        </section>
        <section class="page-contact">
            <div class="contact-colonnes">
                <div class="boite-contact">
                    <h2>
                        Nos coordonnées
                    </h2>
                    <p>
                        <strong>
                            Adresse :
                        </strong>
                        Casablanca, Maroc
                    </p>
                    <p>
                        <strong>
                            Téléphone :
                        </strong>
                        Réception 24h/24
                    </p>
                    <p>
                        <strong>
                            E-mail :
                        </strong>
                        Contact via le formulaire
                    </p>
                    <p>
                        <strong>
                            Réception :
                        </strong>
                        24h/24, 7j/7
                    </p>
                    <p>
                        <strong>
                            Site :
                        </strong>
                        Accessible 24h/24
                    </p>
                    <div class="carte-contact">
                        Royal Azur Hotel
                        <br />
                        Casablanca, Maroc
                    </div>
                </div>
                <div class="boite-contact">
                    <h2>
                        Envoyez-nous un message
                    </h2>
                    <p>
                        Écrivez-nous, nous serons heureux de vous répondre.
                    </p>
                    <?php if ($confirmationContact): ?><p role="status">Message enregistré.</p><?php endif; ?>
                    <?php if ($erreurContact !== ''): ?><p role="alert"><?= e($erreurContact) ?></p><?php endif; ?>
                    <form class="formulaire-contact" method="post" action="contact.php">
                        <input type="hidden" name="csrf" value="<?= e(jeton('csrf_contact')) ?>">
                        <label for="nom">Nom complet</label>
                        <input id="nom" name="nom" maxlength="100" required value="<?= e($contact['nom']) ?>">
                        <label for="email">Adresse e-mail</label>
                        <input id="email" name="email" type="email" maxlength="254" required value="<?= e($contact['email']) ?>">
                        <label for="sujet">Sujet</label>
                        <input id="sujet" name="sujet" maxlength="150" required value="<?= e($contact['sujet']) ?>">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" maxlength="2000" required><?= e($contact['message']) ?></textarea>
                        <button class="btn-envoyer" type="submit">Envoyer le message</button>
                    </form>
                </div>
            </div>
        </section>
    </main>
    <?php require __DIR__ . '/includes/footer.php'; ?>
</body>

</html>