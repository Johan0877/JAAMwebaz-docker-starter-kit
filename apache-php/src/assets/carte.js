const { createApp } = Vue;

createApp({
  data() {
    return {
      inventaire: [],
      nbCases: 6,
      zoom: 0,
      marqueurs: [],
      triche : false,
      debloques : [],
      resolus : [],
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
          return Vue.markRaw({ o, m });
        });
        this.majMarqueurs();
      });
  },

  methods: {
    
    objetParId(id) {
    const trouve = this.marqueurs.find(({ o }) => o.id === id);
    return trouve ? trouve.o : null;
  },


    estDansInventaire(id) {
    return this.inventaire.some(i => i.id === id);
  },

    estVisible(o) {
    if (!o.depart && !this.debloques.includes(o.id)) return false;  
    if (o.type === 'recuperable' && this.estDansInventaire(o.id)) return false; 
    return true;
  },

    majMarqueurs() {
    this.marqueurs.forEach(({ o, m }) => {
      if (this.zoom >= o.min_zoom && this.estVisible(o)) m.addTo(this.map);
      else m.remove();
    });
  },


    debloquer(id) {
    if (id && !this.debloques.includes(id)) {
      this.debloques.push(id);
      this.majMarqueurs();
    }
  },

  clicObjet(o) {
    switch (o.type) {
      case 'recuperable':
        if (this.estDansInventaire(o.id)) return;
        if (this.inventaire.length >= this.nbCases) {
          alert('Votre inventaire est plein.');
          return;
        }
        this.inventaire.push({ id: o.id, nom: o.nom, icone: { url: o.icone_url } });
        this.majMarqueurs();
        break;

      case 'bloque_objet':
        if (this.resolus.includes(o.id)) {
          alert(o.code ? o.nom + ' : le code est ' + o.code : o.nom + ' : déjà résolu.');
          return;
        }
        if (!this.estDansInventaire(o.id_objet_requis)) {
          alert(o.nom + ' : ' + o.indice);
          return;
        }
        this.resolus.push(o.id);
        if (o.code) alert(o.nom + ' : merci ! Le code est ' + o.code);
        else alert(o.nom + ' : merci ! Un nouveau lieu est révélé.');
        this.debloquer(o.id_objet_libere);
        break;

      case 'bloque_code': {
        if (this.resolus.includes(o.id)) {
          alert(o.nom + ' : déjà résolu.');
          return;
        }
        const source = this.objetParId(o.id_objet_requis);
        const saisie = prompt(o.nom + ' : ' + o.indice + '\n\nCode à 4 chiffres :');
        if (saisie === null) return;                      // annulé
        if (source && saisie.trim() === source.code) {
          this.resolus.push(o.id);
          alert('Code correct ! Un nouveau lieu est révélé.');
          this.debloquer(o.id_objet_libere);
        } else {
          alert('Code incorrect.');
        }
        break;
      }

      case 'final':
        if (this.estDansInventaire(o.id_objet_requis)) {
          alert('Bravo, vous avez trouvé le trésor !');
        } else {
          alert(o.nom + ' : ' + o.indice);
        }
        break;
    }
  }
}

    
}).mount('#app');