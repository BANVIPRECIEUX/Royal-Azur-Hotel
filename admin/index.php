<!DOCTYPE html>
<html lang="fr">
 <head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>
   Tableau de bord - Administration Royal Azur Hotel
  </title>
  <link href="style-admin.css?v=3" rel="stylesheet"/>
 </head>
 <body>
  <div class="admin-layout">
   <aside class="sidebar">
    <div class="brand">
     <div class="couronne">
      ♛
     </div>
     <h1>
      ROYAL AZUR
      <br/>
      HOTEL
     </h1>
     <p>
      Espace administrateur
     </p>
    </div>
    <nav aria-label="Menu administration">
     <a class="active" href="index.html">
      <span class="icone">
       ⌂
      </span>
      Tableau de bord
     </a>
     <a class="" href="reservations.html">
      <span class="icone">
       ▦
      </span>
      Réservations
     </a>
     <a class="" href="chambres.html">
      <span class="icone">
       ▰
      </span>
      Chambres
     </a>
     <a class="" href="clients.html">
      <span class="icone">
       ♙
      </span>
      Clients
     </a>
     <a class="" href="messages.html">
      <span class="icone">
       ✉
      </span>
      Messages
     </a>
     <a class="" href="statistiques.html">
      <span class="icone">
       ▥
      </span>
      Statistiques
     </a>
     <a class="" href="parametres.html">
      <span class="icone">
       ⚙
      </span>
      Paramètres
     </a>
    </nav>
    <a class="retour" href="../index.php">
     ↩ Retour au site public
    </a>
   </aside>
   <div class="contenu">
    <header class="topbar">
     <h2>
      Tableau de bord
     </h2>
     <div class="profil">
      <span class="avatar">
       A
      </span>
      Administrateur
     </div>
    </header>
    <main class="interieur">
     <section class="banniere">
      <div>
       <h3>
        Bienvenue dans l’espace administrateur
       </h3>
       <p>
        Royal Azur Hotel · Vue générale de l'activité
       </p>
      </div>
     </section>
     <div class="kpis">
      <div class="kpi">
       <span class="symbole">
        ▦
       </span>
       <strong>
        24
       </strong>
       <p>
        Réservations
       </p>
      </div>
      <div class="kpi">
       <span class="symbole">
        ▰
       </span>
       <strong>
        3
       </strong>
       <p>
        Chambres occupées
       </p>
      </div>
      <div class="kpi">
       <span class="symbole">
        ♙
       </span>
       <strong>
        18
       </strong>
       <p>
        Clients
       </p>
      </div>
      <div class="kpi">
       <span class="symbole">
        ✉
       </span>
       <strong>
        5
       </strong>
       <p>
        Messages reçus
       </p>
      </div>
     </div>
     <div class="grille">
      <section class="panneau">
       <h3>
        Occupation des chambres
       </h3>
       <div class="stat-visuel">
        <div class="anneau">
         <div>
          <strong>
           75 %
          </strong>
          <span>
           occupées
          </span>
         </div>
        </div>
        <div class="legende">
         <p>
          <span class="point">
          </span>
          3 chambres occupées
         </p>
         <p>
          <span class="point clair">
          </span>
          1 chambre disponible
         </p>
         <p>
          <strong>
           Total : 4 chambres
          </strong>
         </p>
        </div>
       </div>
      </section>
      <section class="panneau">
       <h3>
        Dernières réservations
       </h3>
       <div class="table-scroll">
        <table>
         <thead>
          <tr>
           <th>
            N°
           </th>
           <th>
            Client
           </th>
           <th>
            Chambre
           </th>
           <th>
            Arrivée
           </th>
           <th>
            Départ
           </th>
           <th>
            Statut
           </th>
          </tr>
         </thead>
         <tbody>
          <tr>
           <td>
            R001
           </td>
           <td>
            Amine El Fassi
           </td>
           <td>
            Suite Royale
           </td>
           <td>
            10/01/2027
           </td>
           <td>
            14/01/2027
           </td>
           <td>
            <span class="statut ok">
             Confirmée
            </span>
           </td>
          </tr>
          <tr>
           <td>
            R002
           </td>
           <td>
            Sara Benali
           </td>
           <td>
            Confort
           </td>
           <td>
            12/01/2027
           </td>
           <td>
            15/01/2027
           </td>
           <td>
            <span class="statut ok">
             Confirmée
            </span>
           </td>
          </tr>
          <tr>
           <td>
            R003
           </td>
           <td>
            Youssef Idrissi
           </td>
           <td>
            Standard
           </td>
           <td>
            15/01/2027
           </td>
           <td>
            17/01/2027
           </td>
           <td>
            <span class="statut">
             En attente
            </span>
           </td>
          </tr>
         </tbody>
        </table>
       </div>
      </section>
      <section class="panneau large">
       <h3>
        Accès rapides
       </h3>
       <div class="actions">
        <a class="action" href="chambres.html">
         ▰ Gérer les chambres
        </a>
        <a class="action" href="reservations.html">
         ▦ Réservations
        </a>
        <a class="action" href="clients.html">
         ♙ Gérer les clients
        </a>
        <a class="action" href="messages.html">
         ✉ Consulter les messages
        </a>
       </div>
      </section>
     </div>
     <p class="note-bas">
      Données affichées à titre d'exemple. Cet espace sera connecté à PHP et à MySQL lors des prochaines étapes.
     </p>
    </main>
   </div>
  </div>
 </body>
</html>
