<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Le Royaume des Bêtes Féroces</title>
  <meta name="description" content="Six bêtes se cachent en France. Retrouve-les une à une jusqu'au trésor.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Overpass:wght@600;800&family=Source+Serif+4:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/css/accueil.css">
</head>
<body>
  <main class="page">

    <header class="hero">
      <div class="panneau brun">
        <svg class="picto" width="72" height="72" viewBox="0 0 64 64" aria-hidden="true">
          <path d="M32 4C20 4 11 13 11 24c0 15 21 36 21 36s21-21 21-36C53 13 44 4 32 4Z" fill="none" stroke="currentColor" stroke-width="4" stroke-linejoin="round"/>
          <circle cx="32" cy="24" r="7" fill="currentColor"/>
        </svg>
        <h1>Le Royaume des Bêtes Féroces</h1>
      </div>

      <p class="accroche">
        Six bêtes se cachent quelque part en France. Chacune garde un indice
        qui t'envoie vers la suivante, jusqu'au trésor gardé par le roi de la savane.
      </p>

      <a class="bouton" href="/carte">Partir à l'aventure</a>
    </header>

    <div class="route" role="presentation"></div>

    <section class="regles" aria-labelledby="titre-regles">
      <h2 id="titre-regles">Comment jouer</h2>

      <div class="fleche f1">
        <h3>Explore la carte</h3>
        <p>Les bêtes sont posées sur la carte de France. La première se trouve dans une ville réputée pour sa production de volaille.</p>
      </div>
      <div class="fleche f2">
        <h3>Déchiffre l'indice</h3>
        <p>Chaque bête a quelque chose à dire. Certaines veulent d'abord un code.</p>
      </div>
      <div class="fleche f3">
        <h3>Suis la piste</h3>
        <p>L'indice désigne la ville suivante. Le dernier mène au trésor.</p>
      </div>
    </section>

    <aside class="deviation">
      <h2>Bloqué ?</h2>
      <p>
        Sur la carte, coche « Tricher » pour afficher la chaleur des bêtes autour
        de toi. Ça aide, mais ça reste de la triche.
      </p>
    </aside>

    <footer class="pied">
      <p>Projet de cours ING2, Webmapping, Johan Amiel - Aubin Michon</p>
    </footer>

  </main>
</body>
</html>