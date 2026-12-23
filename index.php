<!DOCTYPE html>
<html lang="fr">
 <head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>
   Royal Azur Hotel - Accueil
  </title>
  <link href="css/style.css?v=3" rel="stylesheet"/>
 </head>
 <body>
  <header>
   <h1>
    Royal Azur Hotel
   </h1>
   <nav>
    <a class="active" href="index.php">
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
    <a class="btn-reserver" href="reservation.php">
     Réserver
    </a>
   </nav>
  </header>
  <main>
   <section class="accueil">
    <h2>
     Bienvenue à Royal Azur Hotel
    </h2>
    <p>
     Un hôtel moderne à Casablanca pour un séjour confortable, élégant et reposant.
    </p>
    <div class="groupe-boutons">
     <a class="btn-chambres" href="chambres.php">
      Découvrir nos chambres
     </a>
     <a class="btn-secondaire" href="reservation.php">
      Réserver maintenant
     </a>
    </div>
   </section>
   <section class="recherche-chambres">
    <h2>
     Préparez votre séjour
    </h2>
    <form action="chambres.php" class="form-recherche" method="get">
     <div class="champ-recherche">
      <label for="arrivee">
       Date d'arrivée
      </label>
      <input id="arrivee" name="arrivee" required="" type="date"/>
     </div>
     <div class="champ-recherche">
      <label for="depart">
       Date de départ
      </label>
      <input id="depart" name="depart" required="" type="date"/>
     </div>
     <div class="champ-recherche">
      <label for="personnes">
       Personnes
      </label>
      <select id="personnes" name="personnes">
       <option value="1">
        1 personne
       </option>
       <option selected="" value="2">
        2 personnes
       </option>
       <option value="3">
        3 personnes
       </option>
       <option value="4">
        4 personnes
       </option>
      </select>
     </div>
     <button class="btn-rechercher" type="submit">
      Voir les chambres
     </button>
    </form>
   </section>
   <section class="catalogue-accueil">
    <div class="section-centre">
     <h2 class="titre-section">
      Nos chambres
     </h2>
     <p class="texte-section">
      Choisissez la formule qui convient à votre séjour.
     </p>
     <div class="liste-chambres">
      <div class="chambre">
       <h3>
        Chambre Standard
       </h3>
       <p>
        Une chambre simple, calme et agréable.
       </p>
       <p class="details">
        2 personnes · Wi‑Fi · Télévision
       </p>
       <p class="prix">
        60 € / nuit
       </p>
      </div>
      <div class="chambre">
       <h3>
        Chambre Confort
       </h3>
       <p>
        Plus d'espace et plus de confort pour se détendre.
       </p>
       <p class="details">
        2 personnes · Wi‑Fi · Climatisation
       </p>
       <p class="prix">
        80 € / nuit
       </p>
      </div>
      <div class="chambre">
       <h3>
        Suite
       </h3>
       <p>
        Une formule haut de gamme pour une expérience complète.
       </p>
       <p class="details">
        4 personnes · Wi‑Fi · Salon privé
       </p>
       <p class="prix">
        120 € / nuit
       </p>
      </div>
     </div>
     <a class="btn-voir-chambres" href="chambres.php">
      Voir nos chambres
     </a>
    </div>
   </section>
   <section class="bloc-avantages">
    <div class="section-centre">
     <h2 class="titre-section">
      Pourquoi choisir notre hôtel ?
     </h2>
     <p class="texte-section">
      Le confort, la tranquillité et l’élégance au cœur de Casablanca.
     </p>
     <div class="liste-avantages">
      <div class="avantage">
       <h3>
        Bon emplacement
       </h3>
       <p>
        Une adresse privilégiée pour découvrir Casablanca et ses environs.
       </p>
      </div>
      <div class="avantage">
       <h3>
        Confort
       </h3>
       <p>
        Des espaces pensés pour le repos, la détente et le bien-être.
       </p>
      </div>
      <div class="avantage">
       <h3>
        Service
       </h3>
       <p>
        Une équipe d'accueil disponible et un accompagnement de qualité.
       </p>
      </div>
     </div>
    </div>
   </section>
   <section class="restos-accueil">
    <div class="section-centre">
     <p class="surtitre">
      NOS RESTAURANTS
     </p>
     <h2 class="titre-section">
      Une expérience gastronomique
     </h2>
     <p class="texte-section">
      Quatre univers culinaires pour savourer chaque instant.
     </p>
     <div class="mini-restaurants">
      <div>
       <span>
        ✦
       </span>
       <h3>
        Le Palais Marocain
       </h3>
       <p>
        Cuisine marocaine
       </p>
      </div>
      <div>
       <span>
        ❦
       </span>
       <h3>
        La Terrazza
       </h3>
       <p>
        Cuisine italienne
       </p>
      </div>
      <div>
       <span>
        ☀
       </span>
       <h3>
        Azur Pool Restaurant
       </h3>
       <p>
        Au bord de la piscine
       </p>
      </div>
      <div>
       <span>
        ♛
       </span>
       <h3>
        Le Grand Lounge
       </h3>
       <p>
        Café et pâtisseries
       </p>
      </div>
     </div>
     <a class="btn-principal" href="restaurants.php">
      Découvrir les restaurants
     </a>
    </div>
   </section>
   <section class="avis-clients">
    <div class="section-centre">
     <h2 class="titre-section">
      Ce que disent nos clients
     </h2>
     <p class="texte-section">
      Le confort et la qualité de l’accueil au cœur de chaque séjour.
     </p>
     <div class="liste-avis">
      <article class="avis">
       <p aria-label="5 étoiles" class="etoiles">
        ★★★★★
       </p>
       <p class="commentaire">
        « Une chambre très agréable, lumineuse et confortable. Tout est pensé pour se sentir bien pendant le séjour. »
       </p>
       <p class="auteur-avis">
        Séjour en couple
       </p>
      </article>
      <article class="avis">
       <p aria-label="5 étoiles" class="etoiles">
        ★★★★★
       </p>
       <p class="commentaire">
        « Un accueil attentionné et des espaces soignés. J’ai particulièrement apprécié le calme et la propreté. »
       </p>
       <p class="auteur-avis">
        Voyage professionnel
       </p>
      </article>
      <article class="avis">
       <p aria-label="5 étoiles" class="etoiles">
        ★★★★★
       </p>
       <p class="commentaire">
        « Une belle ambiance et une suite spacieuse. Un cadre idéal pour profiter d’un moment de détente. »
       </p>
       <p class="auteur-avis">
        Séjour en famille
       </p>
      </article>
     </div>
     <p class="note-avis">
      Avis présentés à titre illustratif.
     </p>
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
