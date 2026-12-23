<!DOCTYPE html>
<html lang="fr">
 <head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>
   Royal Azur Hotel - Réservation
  </title>
  <link href="css/style.css?v=3" rel="stylesheet"/>
 </head>
 <body>
  <header>
   <h1>
    Royal Azur Hotel
   </h1>
   <nav>
    <a href="index.php">
     Accueil
    </a>
    <a href="chambres.php">
     Chambres
    </a>
    <a href="restaurants.php">
     Restaurants
    </a>
    <a href="services.php">
     Services
    </a>
    <a href="apropos.php">
     À propos
    </a>
    <a href="contact.php">
     Contact
    </a>
    <a class="btn-reserver active" href="reservation.php">
     Réserver
    </a>
   </nav>
  </header>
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
       Renseignez les informations de votre séjour.
      </p>
      <form class="formulaire-reservation">
       <label for="chambre">
        Type de chambre
       </label>
       <select id="chambre" name="chambre">
        <option>
         Chambre Standard - 60 € / nuit
        </option>
        <option>
         Chambre Confort - 80 € / nuit
        </option>
        <option>
         Suite - 120 € / nuit
        </option>
       </select>
       <label for="arrivee">
        Date d'arrivée
       </label>
       <input id="arrivee" name="arrivee" type="date"/>
       <label for="depart">
        Date de départ
       </label>
       <input id="depart" name="depart" type="date"/>
       <label for="personnes">
        Nombre de personnes
       </label>
       <select id="personnes" name="personnes">
        <option>
         1 personne
        </option>
        <option>
         2 personnes
        </option>
        <option>
         3 personnes
        </option>
        <option>
         4 personnes
        </option>
       </select>
       <label for="nom">
        Nom complet
       </label>
       <input id="nom" name="nom" placeholder="Entrez votre nom complet" type="text"/>
       <label for="email">
        Adresse e-mail
       </label>
       <input id="email" name="email" placeholder="Entrez votre adresse e-mail" type="email"/>
       <label for="demande">
        Demande spéciale
       </label>
       <textarea id="demande" name="demande" placeholder="Exemple : chambre calme, lit double, arrivée tardive..."></textarea>
       <button class="btn-envoyer" type="button">
        Valider la demande
       </button>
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
       <div class="ligne-resume">
        <span>
         Chambre Standard
        </span>
        <strong>
         60 € / nuit
        </strong>
       </div>
       <div class="ligne-resume">
        <span>
         Chambre Confort
        </span>
        <strong>
         80 € / nuit
        </strong>
       </div>
       <div class="ligne-resume">
        <span>
         Suite
        </span>
        <strong>
         120 € / nuit
        </strong>
       </div>
      </div>
      <div class="encart-rappel">
       <p>
        <strong>
         Informations :
        </strong>
        nos chambres sont proposées à partir de 60 € par nuit.
       </p>
      </div>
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
        Choisissez une chambre adaptée à vos besoins.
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
        Indiquez vos coordonnées et vos dates de séjour.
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
  <footer>
   <div class="contenu-footer">
    <div class="bloc-footer">
     <h2>
      Royal Azur Hotel
     </h2>
     <p>
      Un hôtel moderne à Casablanca qui vous offre confort, élégance et un service de qualité.
     </p>
     <div class="reseaux">
      <span>
       f
      </span>
      <span>
       IG
      </span>
      <span>
       ▶
      </span>
     </div>
    </div>
    <div class="bloc-footer">
     <h2>
      Liens utiles
     </h2>
     <div class="liens-footer">
      <a href="index.php">
       Accueil
      </a>
      <a href="chambres.php">
       Chambres
      </a>
      <a href="restaurants.php">
       Restaurants
      </a>
      <a href="services.php">
       Services
      </a>
      <a href="apropos.php">
       À propos
      </a>
      <a href="contact.php">
       Contact
      </a>
     </div>
    </div>
    <div class="bloc-footer">
     <h2>
      Contact
     </h2>
     <div class="contact-footer">
      <p>
       📍 Casablanca, Maroc
      </p>
      <p>
       ☎ Réception 24h/24
      </p>
      <p>
       ✉ Contact via le formulaire
      </p>
     </div>
    </div>
   </div>
   <div class="bas-footer">
    <p>
     © 2026 Royal Azur Hotel. Tous droits réservés. · Accueil 24h/24, 7j/7.
    </p>
   </div>
  </footer>
 </body>
</html>
