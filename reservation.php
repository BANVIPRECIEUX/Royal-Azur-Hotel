<?php
require_once __DIR__ . '/includes/connexion.php';
require_once __DIR__ . '/includes/traitement_reservation.php';

$requete = $pdo->prepare(
    'SELECT id, nom, tarif_nuit FROM types_chambres ORDER BY tarif_nuit'
);
$requete->execute();
$typesChambres = $requete->fetchAll();
$aujourdhuiHotel = dateHotel();
$estCompletCeSoir = $typesChambres && !compterChambresDisponibles(
    $pdo, $aujourdhuiHotel->format('Y-m-d'), $aujourdhuiHotel->modify('+1 day')->format('Y-m-d')
);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>
        Royal Azur Hotel - Réservation
    </title>
    <link href="css/style.css?v=4" rel="stylesheet" />
    <link rel="stylesheet" href="css/compte.css?v=1">
</head>

<body>
    <?php require __DIR__ . '/includes/header.php'; ?>
    <main>
        <section class="titre-page">
            <h2>
                Réserver une chambre
            </h2>
            <p>
                Choisissez votre chambre et préparez votre séjour à Casablanca.
            </p>
        </section>
        <section class="page-reservation">
            <div class="bloc-reservation">
                <div class="bloc-formulaire">
                    <h3>
                        Votre réservation
                    </h3>
                    <p>
                        Choisissez vos dates pour voir les chambres disponibles.
                    </p>
                    <?php if ($estCompletCeSoir): ?>
                        <p class="encart-rappel">Hôtel complet pour cette nuit. Vous pouvez choisir d’autres dates.</p>
                    <?php endif; ?>
                    <?php if ($erreur !== ''): ?>
                        <div class="encart-rappel alerte-reservation erreur" role="alert"><strong>Réservation impossible</strong><p><?= eReservation($erreur) ?></p></div>
                    <?php endif; ?>
                    <?php if ($confirmation !== ''): ?>
                        <div class="encart-rappel alerte-reservation succes" role="status"><strong>Demande reçue</strong><p><?= eReservation($confirmation) ?></p></div>
                    <?php endif; ?>

                    <form action="reservation.php" method="post" class="formulaire-reservation">
                        <input type="hidden" name="csrf" value="<?= eReservation($_SESSION['csrf_reservation']) ?>">

                        <label for="arrivee">Date d'arrivée</label>
                        <input id="arrivee" name="arrivee" type="date" min="<?= eReservation($aujourdhuiHotel->format('Y-m-d')) ?>"
                            value="<?= eReservation($valeurs['arrivee']) ?>" required>

                        <label for="depart">Date de départ</label>
                        <input id="depart" name="depart" type="date"
                            value="<?= eReservation($valeurs['depart']) ?>" required>

                        <label for="chambre">Type de chambre</label>
                        <select id="chambre" name="chambre" required>
                            <option value="">Choisissez un type de chambre</option>
                            <?php foreach ($typesChambres as $type): ?>
                                <option data-nom="<?= eReservation($type['nom']) ?>" value="<?= (int) $type['id'] ?>"<?= $valeurs['chambre'] === (string) $type['id'] ? ' selected' : '' ?>>
                                    <?= eReservation($type['nom']) ?>
                                    - <?= number_format((float) $type['tarif_nuit'], 2, ',', ' ') ?> DH / nuit
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <div id="disponibilites-reservation" hidden>
                            <p id="etat-disponibilites" role="status"></p>
                            <ul id="liste-disponibilites"></ul>
                            <a href="contact.php">Demander de l’aide à l’hôtel</a>
                        </div>

                        <label for="personnes">Nombre de personnes</label>
                        <select id="personnes" name="personnes" required>
                            <?php for ($i = 1; $i <= 4; $i++): ?>
                                <option value="<?= $i ?>"<?= $valeurs['personnes'] === (string) $i ? ' selected' : '' ?>>
                                    <?= $i ?> <?= $i === 1 ? 'personne' : 'personnes' ?>
                                </option>
                            <?php endfor; ?>
                        </select>

                        <label for="nom">Nom complet</label>
                        <input id="nom" name="nom" type="text" maxlength="100" placeholder="Entrez votre nom complet"
                            value="<?= eReservation($valeurs['nom']) ?>" required>

                        <label for="email">Adresse e-mail</label>
                        <input id="email" name="email" type="email" maxlength="254" placeholder="Entrez votre adresse e-mail"
                            value="<?= eReservation($valeurs['email']) ?>" required>

                        <label for="demande">Demande spéciale</label>
                        <textarea id="demande" name="demande" maxlength="1000" placeholder="Exemple : chambre calme, lit double, arrivée tardive..."><?= eReservation($valeurs['demande']) ?></textarea>

                        <button class="btn-envoyer" type="submit">Valider la demande</button>
                    </form>
                </div>
                <div class="bloc-resume">
                    <h3>
                        Votre séjour
                    </h3>
                    <p>
                        Un aperçu des tarifs de nos chambres.
                    </p>
                    <div class="liste-resume">
                        <?php foreach ($typesChambres as $type): ?>
                            <div class="ligne-resume">
                                <span><?= eReservation($type['nom']) ?></span>
                                <strong><?= number_format((float) $type['tarif_nuit'], 2, ',', ' ') ?> DH / nuit</strong>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <section class="encart-rappel" aria-labelledby="titre-apercu-commande">
                        <h3 id="titre-apercu-commande">Aperçu de la commande</h3>
                        <div id="lignes-apercu-commande" class="liste-resume"></div>
                        <p id="montant-apercu-commande" aria-live="polite"></p>
                    </section>
                    <script type="application/json" id="tarifs-apercu-commande"><?= json_encode(
                        array_column($typesChambres, 'tarif_nuit', 'id'),
                        JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
                    ) ?></script>
                    <script>
                    (() => {
                        const formulaire = document.querySelector('form.formulaire-reservation');
                        const zone = document.getElementById('lignes-apercu-commande');
                        const montant = document.getElementById('montant-apercu-commande');
                        const tarifs = JSON.parse(document.getElementById('tarifs-apercu-commande').textContent);
                        if (!formulaire || !zone || !montant) return;

                        const champ = nom => formulaire.elements.namedItem(nom);
                        const valeur = nom => champ(nom).value.trim();
                        const dateUTC = date => /^\d{4}-\d{2}-\d{2}$/.test(date)
                            ? Date.parse(date + 'T00:00:00Z') : NaN;
                        const afficherDate = date => Number.isFinite(dateUTC(date))
                            ? date.split('-').reverse().join('/') : '';
                        // Montants affichés en dirhams, sans changer les valeurs du catalogue.
                        const monnaie = new Intl.NumberFormat('fr-FR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                        const formatDH = centimes => monnaie.format(centimes / 100) + ' DH';
                        let voyageursChoisis = false;

                        function ligne(libelle, texte) {
                            if (!texte) return;
                            const bloc = document.createElement('div');
                            bloc.className = 'ligne-resume';
                            const titre = document.createElement('span');
                            titre.textContent = libelle;
                            const contenu = document.createElement('strong');
                            contenu.textContent = texte;
                            contenu.style.overflowWrap = 'anywhere';
                            bloc.append(titre, contenu);
                            zone.append(bloc);
                        }

                        function actualiser() {
                            zone.replaceChildren();
                            montant.textContent = '';

                            const type = valeur('chambre');
                            const choix = champ('chambre').selectedOptions[0];
                            const arrivee = valeur('arrivee');
                            const depart = valeur('depart');
                            const nombre = Number(valeur('personnes'));
                            const nom = valeur('nom');
                            const email = valeur('email');
                            const demande = valeur('demande');
                            if (type && choix) ligne('Type de chambre', choix.dataset.nom);
                            ligne('Arrivée', afficherDate(arrivee));
                            ligne('Départ', afficherDate(depart));
                            if ((voyageursChoisis || type || arrivee || depart || nom || email || demande) && nombre > 0) {
                                ligne('Voyageurs', nombre + (nombre === 1 ? ' personne' : ' personnes'));
                            }
                            ligne('Nom', nom);
                            ligne('E-mail', email);
                            ligne('Demande spéciale', demande);

                            const tarifCentimes = type && Object.hasOwn(tarifs, type)
                                ? Math.round(Number(tarifs[type]) * 100) : NaN;
                            if (Number.isFinite(tarifCentimes)) {
                                ligne('Tarif par nuit', formatDH(tarifCentimes));
                            }
                            const nuits = (dateUTC(depart) - dateUTC(arrivee)) / 86400000;
                            if (Number.isInteger(nuits) && nuits > 0) {
                                ligne('Durée', nuits + (nuits === 1 ? ' nuit' : ' nuits'));
                                if (Number.isFinite(tarifCentimes)) {
                                    const total = document.createElement('strong');
                                    total.textContent = 'Montant à régler : ' + formatDH(nuits * tarifCentimes);
                                    montant.append(total);
                                }
                            } else if (arrivee && depart) {
                                montant.textContent = 'Choisissez une date de départ après l’arrivée.';
                            }
                        }

                        formulaire.addEventListener('input', actualiser);
                        formulaire.addEventListener('change', evenement => {
                            if (evenement.target === champ('personnes')) voyageursChoisis = true;
                            actualiser();
                        });
                        window.addEventListener('pageshow', actualiser);
                        actualiser();
                    })();
                    </script>
                    <script src="js/disponibilites.js?v=1" defer></script>
                </div>
            </div>
        </section>
        <section class="zone-plus">
            <div class="section-centre">
                <h2 class="titre-section">
                    Comment se passe la réservation ?
                </h2>
                <p class="texte-section">
                    Trois étapes pour préparer votre séjour.
                </p>
                <div class="liste-etapes">
                    <div class="etape">
                        <div class="numero-etape">
                            1
                        </div>
                        <h3>
                            Choisir
                        </h3>
                        <p>
                            Sélectionnez vos dates puis un type de chambre disponible.
                        </p>
                    </div>
                    <div class="etape">
                        <div class="numero-etape">
                            2
                        </div>
                        <h3>
                            Remplir
                        </h3>
                        <p>
                            Indiquez vos coordonnées et le nombre de voyageurs.
                        </p>
                    </div>
                    <div class="etape">
                        <div class="numero-etape">
                            3
                        </div>
                        <h3>
                            Valider
                        </h3>
                        <p>
                            Vérifiez les informations de votre séjour.
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <?php require __DIR__ . '/includes/footer.php'; ?>
</body>

</html>
