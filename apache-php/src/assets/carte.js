const { createApp } = Vue;

createApp({
  data() {
    return {
      inventaire: [],
      nbCases: 6,
      zoom: 0,
      marqueurs: [],
      triche: false
    };
  },

  watch: {
    triche(actif) {
      if (actif) {
        this.heatmapLayer.addTo(this.map);
      } else {
        this.map.removeLayer(this.heatmapLayer);
      }
    }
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

    this.heatmapLayer = L.tileLayer.wms('http://localhost:8080/geoserver/escape/wms', {
  layers: 'escape:objet',
  format: 'image/png',
  transparent: true,
  tileSize: 1024
});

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


    estDansInventaire(o) {
    return this.inventaire.some(i => i.id === o.id);
  },

    majMarqueurs() {
    this.marqueurs.forEach(({ o, m }) => {
      const visible = this.zoom >= o.min_zoom && !this.estDansInventaire(o);
      if (visible) m.addTo(this.map);
      else m.remove();
      });
    },
    clicObjet(o) {
    if (o.type === 'recuperable') {
      if (this.estDansInventaire(o)) return;                 
      if (this.inventaire.length >= this.nbCases) {         
        alert('Votre inventaire est plein.');
        return;
      }
      this.inventaire.push({ id: o.id, nom: o.nom, icone: { url: o.icone_url } });
      this.majMarqueurs();                                   
    } else {
      alert('À venir : énigme de ' + o.nom);
      }
    }
  }
}).mount('#app');