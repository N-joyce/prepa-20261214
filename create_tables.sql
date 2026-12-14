-- create_tables.sql : cooperative de livraison a moto (SQLite)
-- Dates en texte 'YYYY-MM-DD HH:MM:SS' (tournee) ou 'YYYY-MM-DD' (panne, parametre)

PRAGMA foreign_keys = ON;

DROP TABLE IF EXISTS panne;
DROP TABLE IF EXISTS tournee;
DROP TABLE IF EXISTS distance;
DROP TABLE IF EXISTS parametre_salaire;
DROP TABLE IF EXISTS zone;
DROP TABLE IF EXISTS depot;
DROP TABLE IF EXISTS moto;
DROP TABLE IF EXISTS livreur;

-- Tables de reference
CREATE TABLE livreur (
    id_livreur INTEGER PRIMARY KEY AUTOINCREMENT,
    nom        TEXT NOT NULL
);

CREATE TABLE moto (
    id_moto           INTEGER PRIMARY KEY AUTOINCREMENT,
    immatriculation   TEXT NOT NULL UNIQUE,
    versement_minimum REAL NOT NULL DEFAULT 0 CHECK (versement_minimum >= 0)
);

CREATE TABLE depot (
    id_depot INTEGER PRIMARY KEY AUTOINCREMENT,
    nom      TEXT NOT NULL UNIQUE
);

CREATE TABLE zone (
    id_zone INTEGER PRIMARY KEY AUTOINCREMENT,
    nom     TEXT NOT NULL UNIQUE
);

-- Distance en km connue a l'avance pour chaque couple (depot, zone)
CREATE TABLE distance (
    id_depot INTEGER NOT NULL REFERENCES depot(id_depot),
    id_zone  INTEGER NOT NULL REFERENCES zone(id_zone),
    km       REAL    NOT NULL CHECK (km > 0),
    PRIMARY KEY (id_depot, id_zone)
);

-- Une tournee = 1 livreur + 1 moto, du debut a la fin (aller puis retour)
CREATE TABLE tournee (
    id_tournee INTEGER PRIMARY KEY AUTOINCREMENT,
    date_debut TEXT    NOT NULL,
    date_fin   TEXT    NOT NULL,
    recette    REAL    NOT NULL CHECK (recette >= 0),
    carburant  REAL    NOT NULL CHECK (carburant >= 0),
    id_livreur INTEGER NOT NULL REFERENCES livreur(id_livreur),
    id_moto    INTEGER NOT NULL REFERENCES moto(id_moto),
    id_depot   INTEGER NOT NULL,
    id_zone    INTEGER NOT NULL,
    CHECK (date_fin > date_debut),
    FOREIGN KEY (id_depot, id_zone) REFERENCES distance(id_depot, id_zone)
);

-- Periodes de panne d'une moto (peuvent chevaucher deux mois)
CREATE TABLE panne (
    id_panne   INTEGER PRIMARY KEY AUTOINCREMENT,
    id_moto    INTEGER NOT NULL REFERENCES moto(id_moto),
    date_debut TEXT    NOT NULL,
    date_fin   TEXT    NOT NULL,
    CHECK (date_fin >= date_debut)
);

-- Pourcentages du salaire, historises : on prend la ligne avec la plus
-- grande date_application <= au jour calcule
CREATE TABLE parametre_salaire (
    id_param         INTEGER PRIMARY KEY AUTOINCREMENT,
    pct_haut         REAL NOT NULL DEFAULT 25 CHECK (pct_haut BETWEEN 0 AND 100), -- versement >= minimum
    pct_bas          REAL NOT NULL DEFAULT 8  CHECK (pct_bas  BETWEEN 0 AND 100), -- versement <  minimum
    date_application TEXT NOT NULL UNIQUE
);

-- Valeurs initiales (en vigueur depuis le debut)
INSERT INTO parametre_salaire (pct_haut, pct_bas, date_application)
VALUES (25, 8, '2000-01-01');

CREATE INDEX idx_tournee_debut ON tournee(date_debut);
CREATE INDEX idx_tournee_moto  ON tournee(id_moto);
CREATE INDEX idx_panne_moto    ON panne(id_moto, date_debut);
