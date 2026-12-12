<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Le Royaume des Bêtes Féroces</title>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/vue@3.4.38/dist/vue.global.prod.js"></script>

  <link rel="stylesheet" href="/css/carte.css">
</head>
<body>
  <div id="app">
    <header>
      <h1>Le Royaume des Bêtes Féroces</h1>

      <label class="triche">
        <input type="checkbox" v-model="triche" autocomplete="off"> Tricher
      </label>

      <div class="inventaire" aria-label="Inventaire">
        <div v-for="n in nbCases" :key="n" class="case" :class="{ pleine: inventaire[n - 1] }">
          <img v-if="inventaire[n - 1]" :src="inventaire[n - 1].icone.url" :alt="inventaire[n - 1].nom">
        </div>
      </div>
    </header>

    <div id="carte"></div>
    <div class="zoom-info">Zoom : {{ zoom }}</div>
  </div>

  <script src="/assets/carte.js"></script>
</body>
</html>