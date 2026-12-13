<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Le Royaume des Bêtes Féroces</title>
  <meta name="description" content="Un escape game géographique : traverse la France, rassemble des objets, déchiffre les indices et retrouve le trésor.">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,800&display=swap">
  <link rel="stylesheet" href="/css/accueil.css">
</head>
<body>
  <main>
    <section class="hero">
      <div class="hero-texte">
        <h1>Le Royaume des Bêtes Féroces</h1>
        <p class="accroche">
          Un trésor a disparu. Chaque bête de France croit savoir qui l'a pris,
          et aucune ne parlera sans contrepartie.
        </p>
        <a class="bouton" href="/carte">Commencer l'aventure</a>
        <p class="note">Sur ordinateur, avec une souris, c'est plus confortable.</p>
      </div>

      <figure class="hero-carte">
        <svg viewBox="0 0 660 600" role="img" aria-label="Carte au trésor : sept points reliés par un chemin pointillé à travers la France">
          <defs>
            <mask id="trace" maskUnits="userSpaceOnUse" x="0" y="0" width="660" height="600">
              <path class="trace-masque" pathLength="1"
                    d="M35 202 L492 46 L560 92 L598 211 L507 326 L460 515 L397 554"/>
            </mask>
          </defs>

          <path class="chemin" mask="url(#trace)"
                d="M35 202 L492 46 L560 92 L598 211 L507 326 L460 515 L397 554"/>

          <g class="points">
            <circle cx="35"  cy="202" r="9"/>
            <circle cx="492" cy="46"  r="9"/>
            <circle cx="560" cy="92"  r="9"/>
            <circle cx="598" cy="211" r="9"/>
            <circle cx="507" cy="326" r="9"/>
            <circle cx="460" cy="515" r="9"/>
            <circle cx="397" cy="554" r="9"/>
          </g>
        </svg>
      </figure>
    </section>

    <section class="regles" aria-labelledby="titre-regles">
      <h2 id="titre-regles">Les règles du jeu</h2>
      <ol>
        <li>
          <h3>Explore la carte</h3>
          <p>Zoome sur la France : les créatures n'apparaissent qu'à partir d'un certain niveau de zoom.</p>
        </li>
        <li>
          <h3>Remplis ton inventaire</h3>
          <p>Ramasse les objets utiles. Tu as six cases, pas une de plus.</p>
        </li>
        <li>
          <h3>Écoute les indices</h3>
          <p>Certaines bêtes veulent un objet précis, d'autres un code. À toi de trouver où chercher.</p>
        </li>
        <li>
          <h3>Retrouve le trésor</h3>
          <p>Une seule créature le détient vraiment. Il faudra arriver jusqu'à elle avec le bon objet.</p>
        </li>
      </ol>
    </section>

    <section class="bestiaire" aria-labelledby="titre-bestiaire">
      <h2 id="titre-bestiaire">Les bêtes que tu croiseras</h2>
      <ul>
        <li><img src="/Images/poulet.jpg"    alt="Le Poulet"    loading="lazy"></li>
        <li><img src="/Images/sanglier.jpg"  alt="Le Sanglier"  loading="lazy"></li>
        <li><img src="/Images/crocodile.jpg" alt="Le Crocodile" loading="lazy"></li>
        <li><img src="/Images/chameau.jpg"   alt="Le Chameau"   loading="lazy"></li>
        <li><img src="/Images/graoully.jpg"  alt="Le Graoully"  loading="lazy"></li>
        <li><img src="/Images/merlu.webp"    alt="Le Merlu"     loading="lazy"></li>
        <li><img src="/Images/lion.jpg"      alt="Le Lion"      loading="lazy"></li>
      </ul>
      <a class="bouton" href="/carte">Partir à la recherche du trésor</a>
    </section>
  </main>

  <footer>Projet d'escape game géographique · ING2 Géodata</footer>
</body>
</html>