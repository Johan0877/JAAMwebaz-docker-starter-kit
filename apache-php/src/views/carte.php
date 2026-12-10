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
      <div class="inventaire" aria-label="Inventaire">
        <div v-for="n in nbCases" :key="n" class="case" :class="{ pleine: inventaire[n - 1] }">
          <img v-if="inventaire[n - 1]" :src="inventaire[n - 1].icone.url" :alt="inventaire[n - 1].nom">
        </div>
      </div>
    </header>

    <div id="carte"></div>
    <div class="zoom-info">Zoom : {{ zoom }}</div>
  </div>

  <script>
   const { createApp } = Vue;

  createApp({
    data() {
      return {
        inventaire: [],
        nbCases: 6,
        zoom: 0,
        marqueurs: [] 
      };         
    },

    mounted() {
      this.map = L.map('carte', {
        center: [46.6, 2.5],
        zoom: 6,
        minZoom: 5,
        maxZoom: 19,
        maxBounds: [[41.0, -5.8], [51.5, 10.0]]
      });

      L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
      }).addTo(this.map);

      this.zoom = this.map.getZoom();
      this.map.on('zoomend', () => {
        this.zoom = this.map.getZoom();
        this.majMarqueurs();                 
      });

     
      fetch('/api/objets')
        .then(r => r.json())
        .then(objets => {
          this.marqueurs = objets.map(o => {
            const m = L.marker([o.lat, o.lon], {
              icon: L.icon({
                iconUrl: o.icone_url,
                iconSize: [o.icone_largeur, o.icone_hauteur],
                iconAnchor: [o.icone_ancre_x, o.icone_ancre_y]
              })
            });
            m.on('click', () => this.clicObjet(o));
            return { o, m };
          });
          this.majMarqueurs();
        });
    },

    
    methods: {
      majMarqueurs() {
        this.marqueurs.forEach(({ o, m }) => {
          if (this.zoom >= o.min_zoom) m.addTo(this.map);
          else m.remove();
        });
      },
      clicObjet(o) {
        if (o.type === 'recuperable') {
          this.inventaire.push({ nom: o.nom, icone: { url: o.icone_url } });
        } else {
          alert('À venir : énigme de ' + o.nom);
        }
      }
    }
  }).mount('#app');
  </script>
</body>
</html>
