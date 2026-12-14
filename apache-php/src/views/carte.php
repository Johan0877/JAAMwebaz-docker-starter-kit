<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Le Royaume des Bêtes Féroces</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Overpass:wght@600;800&family=Source+Serif+4:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/vue@3.4.38/dist/vue.global.prod.js"></script>

  <link rel="stylesheet" href="/css/carte.css">
</head>
<body>
  <div id="app">
    <header>
      <h1>Le Royaume des Bêtes Féroces</h1>

      <div class="chrono" role="timer" aria-label="Temps écoulé">{{ chrono }}</div>

      <div class="outils">
        <label class="triche">
          <input type="checkbox" v-model="triche" autocomplete="off"> Tricher
        </label>
        <button type="button" class="btn petit" @click="ouvrirCarnet">Carnet d'indices</button>
        <button type="button" class="btn petit" @click="ouvrirClassement()">Classement</button>
      </div>

      <div class="inventaire" aria-label="Inventaire">
        <button v-for="n in nbCases" :key="n" type="button"
                class="case" :class="{ pleine: inventaire[n - 1] }"
                :disabled="!inventaire[n - 1]"
                :title="inventaire[n - 1] ? inventaire[n - 1].nom : 'Case vide'"
                @click="voirObjet(inventaire[n - 1])">
          <img v-if="inventaire[n - 1]" :src="inventaire[n - 1].icone.url" :alt="inventaire[n - 1].nom">
        </button>
      </div>
    </header>

    <div id="carte"></div>
    <div class="zoom-info">
      Zoom : {{ zoom }}<template v-if="zoom < zoomBetes"> – zoome sur une ville pour repérer les bêtes</template>
    </div>

    <div class="voile" v-if="dialogue" @click.self="fermer">
      <section class="dialogue" :class="dialogue.ton" role="dialog" aria-modal="true"
               aria-labelledby="dlg-titre" ref="dlg">
        <div class="corps">
          <div class="dlg-tete">
            <img v-if="dialogue.image" class="portrait" :src="dialogue.image" alt="">
            <h2 id="dlg-titre">{{ dialogue.titre }}</h2>
          </div>

          <p v-for="(p, i) in dialogue.paroles" :key="i" class="parole">{{ p }}</p>

          <div v-if="dialogue.code" class="code-bloc">
            <p class="code-legende">Le code à retenir</p>
            <div class="plaque" aria-label="Code">
              <span v-for="(c, i) in String(dialogue.code).split('')" :key="i">{{ c }}</span>
            </div>
          </div>

          <div v-if="dialogue.enigme" class="enigme">
            <h3>Énigme</h3>
            <p>{{ dialogue.enigme }}</p>
          </div>

          <ul v-if="dialogue.liste" class="liste-carnet">
            <li v-for="e in [...dialogue.liste].reverse()" :key="e.id">
              <img v-if="e.icone" :src="e.icone" alt="">
              <span v-else class="sans-image" aria-hidden="true"></span>
              <div>
                <strong>{{ e.nom }}</strong>
                <p>{{ e.enigme }}</p>
                <p v-if="e.code" class="code-mini">Code : {{ e.code }}</p>
              </div>
            </li>
          </ul>

          <template v-if="dialogue.classement">
            <ol v-if="dialogue.classement.length" class="classement">
              <li v-for="(s, i) in dialogue.classement" :key="s.id" :class="{ moi: s.id === dialogue.monId }">
                <span class="rang">{{ i + 1 }}</span>
                <span class="pseudo">{{ s.pseudo }}</span>
                <span class="temps">{{ formater(s.temps) }}</span>
              </li>
            </ol>
            <p v-else class="parole">Personne n'a encore terminé le jeu. À toi de jouer !</p>
          </template>

          <form v-if="dialogue.pseudo" class="saisie" @submit.prevent="enregistrerScore">
            <label for="pseudo-in">Ton pseudo pour le classement</label>
            <input id="pseudo-in" class="pseudo" v-model="pseudoSaisie" maxlength="20" autocomplete="off">
            <p v-if="erreur" class="msg-erreur" role="alert">{{ erreur }}</p>
            <div class="actions">
              <button type="submit" class="btn">Enregistrer mon temps</button>
              <button type="button" class="btn secondaire" @click="ouvrirClassement()">Passer</button>
            </div>
          </form>

          <form v-else-if="dialogue.saisie" class="saisie" @submit.prevent="validerCode">
            <label for="code-in">Code à 4 chiffres</label>
            <input id="code-in" :key="essais" v-model="saisie" :class="{ faux: erreur }"
                   inputmode="numeric" pattern="[0-9]{4}" maxlength="4" autocomplete="off">
            <p v-if="erreur" class="msg-erreur" role="alert">{{ erreur }}</p>
            <div class="actions">
              <button type="submit" class="btn">Tester ce code</button>
              <button type="button" class="btn secondaire" @click="fermer">Plus tard</button>
            </div>
          </form>

          <div v-else class="actions">
            <button v-if="dialogue.rejouer" type="button" class="btn" @click="rejouer">Rejouer</button>
            <button type="button" class="btn" :class="{ secondaire: dialogue.rejouer }" @click="fermer">
              {{ dialogue.rejouer ? 'Rester sur la carte' : 'Continuer' }}
            </button>
          </div>
        </div>
      </section>
    </div>
  </div>

  <script src="/assets/carte.js"></script>
</body>
</html>