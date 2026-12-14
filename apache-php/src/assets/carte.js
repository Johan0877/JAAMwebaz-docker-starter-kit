const { createApp } = Vue;

const minuscule = s => s.charAt(0).toLowerCase() + s.slice(1);

createApp({
  data() {
    return {
      inventaire: [],
      nbCases: 6,
      zoom: 0,
      zoomBetes: 13,
      marqueurs: [],
      triche: false,
      debloques: [],
      resolus: [],
      utilises: [],            
      carnet: [{
        id: 'depart',
        nom: 'Point de départ',
        icone: null,
        enigme: "La première bête se trouve dans une ville réputée pour la qualité de sa volaille.",
        code: null
      }],
      dialogue: null,
      saisie: '',
      erreur: '',
      essais: 0,
      temps: 0,               
      fini: false,             
      pseudoSaisie: ''
    };
  },

  computed: {
    chrono() {
      return this.formater(this.temps);
    }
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

    window.addEventListener('keydown', e => {
      if (e.key === 'Escape' && this.dialogue) this.fermer();
    });

    this.demarrerChrono();

    fetch('/api/objets')
      .then(r => r.json())
      .then(objets => {
        this.zoomBetes = Math.min(...objets.map(o => o.min_zoom));
        this.marqueurs = objets.map(o => {
          const m = L.marker([o.lat, o.lon], {
            title: o.nom,
            alt: o.nom,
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
      })
      .catch(() => {
        this.ouvrir({
          titre: 'Les bêtes sont introuvables',
          paroles: ["La liste des bêtes n'a pas pu être chargée. Vérifie que l'API répond sur /api/objets, puis recharge la page."]
        });
      });
  },

  methods: {

    formater(secondes) {
      const m = Math.floor(secondes / 60);
      return m + ':' + String(secondes % 60).padStart(2, '0');
    },

    demarrerChrono() {
      this.debut = Date.now();
      this.minuteur = setInterval(() => {
        this.temps = Math.floor((Date.now() - this.debut) / 1000);
      }, 250);
    },

    arreterChrono() {
      clearInterval(this.minuteur);
      this.temps = Math.floor((Date.now() - this.debut) / 1000);
      this.fini = true;
    },

    async ouvrirClassement(monId = null) {
      let liste;
      try {
        const r = await fetch('/api/scores');
        if (!r.ok) throw new Error('HTTP ' + r.status);
        liste = await r.json();
      } catch (e) {
        this.ouvrir({
          titre: 'Classement',
          paroles: ["Le classement n'a pas pu être chargé."],
          rejouer: this.fini
        });
        return;
      }
      this.ouvrir({ titre: 'Classement', classement: liste, monId, ton: 'carnet', rejouer: this.fini });
    },

    async enregistrerScore() {
      if (this.envoi) return;
      const pseudo = this.pseudoSaisie.trim();
      if (!pseudo) {
        this.erreur = 'Choisis un pseudo.';
        return;
      }
      this.envoi = true;
      try {
        const r = await fetch('/api/scores', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ pseudo, temps: this.temps })
        });
        if (!r.ok) throw new Error('HTTP ' + r.status);
        const { id } = await r.json();
        this.envoi = false;
        this.ouvrirClassement(id);
      } catch (e) {
        this.envoi = false;
        this.erreur = "Impossible d'enregistrer ton temps. Réessaie.";
      }
    },

    objetParId(id) {
      const trouve = this.marqueurs.find(({ o }) => o.id === id);
      return trouve ? trouve.o : null;
    },

    estDansInventaire(id) {
      return this.inventaire.some(i => i.id === id);
    },

    estVisible(o) {
      if (!o.depart && !this.debloques.includes(o.id)) return false;
      if (o.type === 'recuperable' &&
          (this.estDansInventaire(o.id) || this.utilises.includes(o.id))) return false;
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

    consommer(id) {
      this.inventaire = this.inventaire.filter(i => i.id !== id);
      if (!this.utilises.includes(id)) this.utilises.push(id);
      this.majMarqueurs();
    },

    noter(o, enigme, code) {
      if (!enigme && !code) return;
      if (this.carnet.some(e => e.id === o.id)) return;
      this.carnet.push({ id: o.id, nom: o.nom, icone: o.icone_url, enigme, code: code || null });
    },

    ouvrir(d) {
      this.saisie = '';
      this.pseudoSaisie = '';
      this.erreur = '';
      this.dialogue = {
        ton: '', image: null, paroles: [], enigme: null, code: null,
        saisie: false, rejouer: false, liste: null, objet: null,
        pseudo: false, classement: null, monId: null,
        ...d
      };
      this.$nextTick(() => {
        const cible = this.$refs.dlg && this.$refs.dlg.querySelector('input, .btn');
        if (cible) cible.focus();
      });
    },

    parler(o, extra = {}) {
      this.ouvrir({ titre: o.nom, image: o.icone_url, objet: o, ...extra });
    },

    fermer() {
      if (this.dialogue && this.dialogue.pseudo) return;
      this.dialogue = null;
    },

    rejouer() {
      window.location.reload();
    },

    ouvrirCarnet() {
      this.ouvrir({ titre: "Carnet d'indices", liste: this.carnet, ton: 'carnet' });
    },

    voirObjet(item) {
      if (!item) return;
      const note = this.carnet.find(e => e.id === (item.source || item.id));
      this.ouvrir({
        titre: item.nom,
        image: item.icone.url,
        paroles: ['Tu le gardes précieusement.'],
        enigme: note ? note.enigme : null
      });
    },

    clicObjet(o) {
      if (this.fini) return;
      switch (o.type) {
        case 'recuperable': return this.ramasser(o);
        case 'bloque_objet': return this.echangerObjet(o);
        case 'bloque_code': return this.ouvrirCoffre(o);
        case 'final': return this.rencontrerFinal(o);
      }
    },

    ramasser(o) {
      // Une bête « donneuse » (ex. le Graoully) remet l'objet qu'elle libère (les clés)
      // au lieu de rejoindre elle-même l'inventaire.
      const cadeau = o.id_objet_libere ? this.objetParId(o.id_objet_libere) : null;
      const objet = cadeau && cadeau.type === 'recuperable' ? cadeau : o;
      const donneur = objet !== o;

      if (donneur && this.resolus.includes(o.id)) {
        this.parler(o, { paroles: ["Je t'ai déjà tout donné, voyageur."], enigme: o.enigme });
        return;
      }
      if (!donneur && this.estDansInventaire(o.id)) return;

      if (this.inventaire.length >= this.nbCases) {
        this.parler(o, { titre: 'Inventaire plein', paroles: ["Tu ne peux plus rien porter. Remets un objet à son propriétaire avant de continuer."] });
        return;
      }
      this.inventaire.push({ id: objet.id, source: o.id, nom: objet.nom, icone: { url: objet.icone_url } });
      if (donneur) this.resolus.push(o.id);
      this.majMarqueurs();
      this.noter(o, o.enigme);

      const paroles = [o.indice].filter(Boolean);
      if (donneur) paroles.push('Tu reçois ' + minuscule(objet.nom) + '.');
      this.parler(o, {
        titre: donneur ? o.nom : o.nom + ' rejoint ton inventaire',
        paroles,
        enigme: o.enigme,
        ton: 'objet'
      });
    },

    echangerObjet(o) {
      if (this.resolus.includes(o.id)) {
        this.parler(o, {
          paroles: ["On s'est déjà tout dit, voyageur."],
          enigme: o.enigme,
          code: o.code
        });
        return;
      }
      if (!this.estDansInventaire(o.id_objet_requis)) {
        this.parler(o, { paroles: [o.indice] });
        return;
      }
      const requis = this.objetParId(o.id_objet_requis);
      this.resolus.push(o.id);
      this.consommer(o.id_objet_requis);
      this.noter(o, o.enigme, o.code);
      this.parler(o, {
        paroles: [requis ? 'Tu remets ' + minuscule(requis.nom) + '. Marché conclu !' : 'Marché conclu !'],
        enigme: o.enigme,
        code: o.code,
        ton: 'succes'
      });
      this.debloquer(o.id_objet_libere);
    },

    ouvrirCoffre(o) {
      if (this.resolus.includes(o.id)) {
        this.parler(o, { paroles: ['La porte est déjà ouverte.'], enigme: o.enigme });
        return;
      }
      this.parler(o, { paroles: [o.indice], saisie: true, ton: 'code' });
    },

    validerCode() {
      const o = this.dialogue.objet;
      const source = this.objetParId(o.id_objet_requis);
      if (source && this.saisie.trim() === String(source.code)) {
        this.resolus.push(o.id);
        this.noter(o, o.enigme);
        this.parler(o, {
          paroles: ["Clac ! Le verrou cède et la porte s'ouvre."],
          enigme: o.enigme,
          ton: 'succes'
        });
        this.debloquer(o.id_objet_libere);
      } else {
        this.erreur = 'Code incorrect : le verrou ne bouge pas.';
        this.saisie = '';
        this.essais++;
        this.$nextTick(() => {
          const champ = this.$refs.dlg && this.$refs.dlg.querySelector('input');
          if (champ) champ.focus();
        });
      }
    },

    rencontrerFinal(o) {
      if (this.estDansInventaire(o.id_objet_requis)) {
        this.arreterChrono();
        this.parler(o, {
          titre: 'Le trésor est à toi !',
          paroles: [
            "Mes clés ! Elles étaient donc bien chez le monstre de Metz. Mon bolide démarre au quart de tour.",
            "Le coffre était dans la voiture depuis le début : prends le trésor, tu l'as mérité.",
            "Ton temps : " + this.chrono + ". Inscris-le au classement !"
          ],
          ton: 'victoire',
          pseudo: true
        });
      } else {
        this.noter(o, o.enigme);
        this.parler(o, { paroles: [o.indice], enigme: o.enigme });
        this.debloquer(o.id_objet_libere);
      }
    }
  }

}).mount('#app');