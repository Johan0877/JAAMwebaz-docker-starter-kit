CREATE EXTENSION IF NOT EXISTS postgis;

CREATE TABLE objet (
    id               SERIAL PRIMARY KEY,
    nom              VARCHAR(100) NOT NULL,
    geom             geometry(Point, 4326) NOT NULL,
    min_zoom         INTEGER NOT NULL DEFAULT 15,
    depart           BOOLEAN NOT NULL DEFAULT false,
    type             VARCHAR(20) NOT NULL
        CHECK (type IN ('recuperable','code','bloque_objet','bloque_code','final')),
    -- icône
    icone_url        VARCHAR(255) NOT NULL,
    icone_largeur    INTEGER NOT NULL DEFAULT 40,
    icone_hauteur    INTEGER NOT NULL DEFAULT 40,
    icone_ancre_x    INTEGER NOT NULL DEFAULT 20,
    icone_ancre_y    INTEGER NOT NULL DEFAULT 40,
    -- spécifique aux types
    code             CHAR(4),
    indice           TEXT,
    id_objet_requis  INTEGER REFERENCES objet(id),
    id_objet_libere  INTEGER REFERENCES objet(id)
);

CREATE INDEX objet_geom_idx ON objet USING GIST (geom);

-- Table des scores
CREATE TABLE score (
    id     SERIAL PRIMARY KEY,
    pseudo VARCHAR(50) NOT NULL,
    score  INTEGER NOT NULL,
    date   TIMESTAMP NOT NULL DEFAULT now()
);

-- Données (lon, lat)
INSERT INTO objet (id, nom, geom, min_zoom, depart, type, icone_url, code, indice, id_objet_requis, id_objet_libere) VALUES
-- 1) Trésor caché : le poulet de Bresse (Bourg-en-Bresse)
(1, 'Le Poulet',   ST_SetSRID(ST_MakePoint(5.2258, 46.2052), 4326), 6, true,  'recuperable',  'C:\Users\johan\Documents\Geodata\2ème Année\Projet Web\poulet.jpg',    NULL,   NULL, NULL, NULL),
-- 2) Trésor volé par le sanglier des Ardennes (Sedan), qui envoie vers l'animal du désert
(2, 'Le Sanglier', ST_SetSRID(ST_MakePoint(4.9400, 49.7010), 4326), 6, true,  'bloque_objet', 'C:\Users\johan\Documents\Geodata\2ème Année\Projet Web\sanglier.jpg',  NULL,   'Il se méfie de ceux qui n''ont rien à lui offrir... Le trésor est parti dans le sud, entre les mains d''un animal emblématique du désert.', 1, 4),
-- 3) Crocodile (Nîmes) : donne le code pour Béziers, mais veut d'abord un merlu de Lorient
(3, 'Le Crocodile',ST_SetSRID(ST_MakePoint(4.3601, 43.8367), 4326), 6, true,  'bloque_objet', 'C:\Users\johan\Documents\Geodata\2ème Année\Projet Web\crocodile.jpg', '4217', 'Je connais le code qui ouvre la porte de Béziers, mais j''ai d''abord une petite faim : rapporte-moi un merlu de Bretagne.', 7, NULL),
-- 4) Chameau (Béziers) : une bête féroce, emblème d'une marque de voitures, lui a volé le trésor
(4, 'Le Chameau',  ST_SetSRID(ST_MakePoint(3.2158, 43.3442), 4326), 6, false, 'bloque_code',  'C:\Users\johan\Documents\Geodata\2ème Année\Projet Web\chameau.jpg',  NULL,   'Une bête féroce, emblème d''une marque de voitures, m''a volé le trésor... Mais je ne dirai rien sans le code. Cherche-le du côté de Nîmes.', 3, 6),
-- 5) Graoully (Metz) : a piqué les clés de voiture du lion
(5, 'Le Graoully', ST_SetSRID(ST_MakePoint(6.1757, 49.1193), 4326), 6, true,  'recuperable',  'C:\Users\johan\Documents\Geodata\2ème Année\Projet Web\graoully.jpg',  NULL,   'J''ai piqué les clés de voiture du lion...', NULL, NULL),
-- 6) Lion (Belfort) : donne le trésor
(6, 'Le Lion',     ST_SetSRID(ST_MakePoint(6.8628, 47.6379), 4326), 6, false, 'final',        'C:\Users\johan\Documents\Geodata\2ème Année\Projet Web\lion.jpg',      NULL,   'Sans mes clés de voiture, pas de trésor !', 5, NULL),
-- Objet à rapporter au crocodile : le merlu de Lorient
(7, 'Le Merlu',    ST_SetSRID(ST_MakePoint(-3.3702, 47.7482), 4326),6, true,  'recuperable',  "C:\Users\johan\Documents\Geodata\2ème Année\Projet Web\merlu.webp",     NULL,   NULL, NULL, NULL);

SELECT setval('objet_id_seq', (SELECT MAX(id) FROM objet));