CREATE EXTENSION IF NOT EXISTS postgis;
CREATE SCHEMA IF NOT EXISTS escape;
SET search_path TO escape, public;

CREATE TABLE objet (
  id               serial PRIMARY KEY,
  nom              text NOT NULL,
  geom             geometry(Point, 4326) NOT NULL,
  min_zoom         integer NOT NULL DEFAULT 13,
  depart           boolean NOT NULL DEFAULT false,   
  type             text NOT NULL,                    
  icone_url        text NOT NULL,
  icone_largeur    integer NOT NULL DEFAULT 40,
  icone_hauteur    integer NOT NULL DEFAULT 40,
  icone_ancre_x    integer NOT NULL DEFAULT 20,
  icone_ancre_y    integer NOT NULL DEFAULT 40,
  code             text,                             
  indice           text,                             
  enigme           text,                             
  id_objet_requis  integer,                          
  id_objet_libere  integer                          
);

CREATE TABLE IF NOT EXISTS scores (
    id SERIAL PRIMARY KEY,
    pseudo VARCHAR(50) NOT NULL,
    temps_secondes INTEGER NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO objet (id, nom, geom, min_zoom, depart, type, icone_url, code, indice, enigme, id_objet_requis, id_objet_libere) VALUES

(1, 'Le Poulet', ST_SetSRID(ST_MakePoint(5.2258, 46.2052), 4326), 13, true, 'recuperable', '/Images/poulet.jpg', NULL,
 'Cot cot ! Ne me plume pas, voyageur : je te serai plus utile comme monnaie d''échange.',
 'Emporte-moi là où se dresse le plus vaste château fort d''Europe, au bord de la Meuse, dans la ville où un empereur a rendu son épée en 1870.',
 NULL, NULL),

(2, 'Le Sanglier', ST_SetSRID(ST_MakePoint(4.9400, 49.7010), 4326), 13, true, 'bloque_objet', '/Images/sanglier.jpg', NULL,
 'Grouin ! Dans les Ardennes, on ne parle pas aux mains vides. Apporte-moi une volaille aux pattes bleues, aux plumes blanches et à la crête rouge : la seule bête qui porte les couleurs du drapeau.',
 'Délicieux ! En remerciement, voici de quoi poursuivre ta route : cherche la ville natale de Pierre-Paul Riquet, là où le Canal du Midi franchit une rivière sur un pont et dévale un escalier d''écluses. Un habitant du désert y garde une porte à code.',
 1, 4),

(3, 'Le Crocodile', ST_SetSRID(ST_MakePoint(4.3601, 43.8367), 4326), 13, true, 'bloque_objet', '/Images/crocodile.jpg', '4217',
 'Je connais le code qui ouvre la porte du désert, mais j''ai un petit creux. Rapporte-moi un merlu bien frais de la ville bretonne née de la Compagnie des Indes, dont le port de pêche de Keroman est dominé par d''anciennes bases de sous-marins.',
 'Délicieux ! Voici le code. Retourne le confier au gardien de la porte, sur les bords du canal qui relie l''Atlantique à la Méditerranée.',
 7, NULL),

(4, 'Le Chameau', ST_SetSRID(ST_MakePoint(3.2158, 43.3442), 4326), 13, false, 'bloque_code', '/Images/chameau.jpg', NULL,
 'Cette porte ne s''ouvre qu''avec un code à quatre chiffres, et je ne le connais pas. Il est gardé par un reptile enchaîné à un palmier sur les armes d''une ville du Gard, héritage de vétérans romains revenus d''Égypte.',
 'La porte s''ouvre sur un coffre vide, mais une note est restée : « Le trésor a pris la route de l''Est. Cherche la ville du Territoire où un lion de grès rose, sculpté par l''auteur de la Statue de la Liberté, monte la garde sous une citadelle de Vauban. Il est l''emblème d''une célèbre marque de voitures. »',
 3, 6),

(5, 'Le Graoully', ST_SetSRID(ST_MakePoint(6.1757, 49.1193), 4326), 13, false, 'recuperable', '/Images/graoully.jpg', NULL,
 'Tu m''as déniché ! Oui, c''est moi qui ai chipé les clés de voiture du lion, pour rire. Tiens, rends-les-lui avant qu''il ne rugisse trop fort.',
 'Retourne à Belfort, sous la citadelle, et rends ses clés au lion : le trésor est à toi.',
 NULL, 8),

(6, 'Le Lion', ST_SetSRID(ST_MakePoint(6.8628, 47.6379), 4326), 13, false, 'final', '/Images/lion.jpg', NULL,
 'Grrr ! Sans mes clés de voiture, pas de trésor. C''est un monstre qui me les a chipées, ce dragon farceur. Rapporte-les-moi et le trésor est à toi.',
 'Cherche la ville qui fut capitale du royaume d''Austrasie, dont la cathédrale est surnommée la « Lanterne du Bon Dieu ». Une légende y parle d''un dragon chassé de l''amphithéâtre par un saint.',
 8, 5),

(7, 'Le Merlu', ST_SetSRID(ST_MakePoint(-3.3702, 47.7482), 4326), 13, true, 'recuperable', '/Images/merlu.webp', NULL,
 'Un beau merlu de ligne, encore luisant de la marée.',
 'Dépêche-toi : plus il attend, plus il sent. Rapporte-le à celui qui l''a commandé, à l''ombre des arènes romaines.',
 NULL, NULL),

(8, 'Les Clés de voiture', ST_SetSRID(ST_MakePoint(6.1757, 49.1193), 4326), 13, false, 'recuperable', '/Images/cle_voiture.png', NULL,
 NULL, NULL, NULL, NULL);

SELECT setval('objet_id_seq', (SELECT MAX(id) FROM objet));