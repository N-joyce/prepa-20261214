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

CREATE TABLE distance (
    id_depot INTEGER NOT NULL REFERENCES depot(id_depot),
    id_zone  INTEGER NOT NULL REFERENCES zone(id_zone),
    km       REAL    NOT NULL CHECK (km > 0),
    PRIMARY KEY (id_depot, id_zone)
);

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

CREATE TABLE panne (
    id_panne   INTEGER PRIMARY KEY AUTOINCREMENT,
    id_moto    INTEGER NOT NULL REFERENCES moto(id_moto),
    date_debut TEXT    NOT NULL,
    date_fin   TEXT    NOT NULL,
    CHECK (date_fin >= date_debut)
);

CREATE TABLE parametre_salaire (
    id_param         INTEGER PRIMARY KEY AUTOINCREMENT,
    pct_haut         REAL NOT NULL DEFAULT 25 CHECK (pct_haut BETWEEN 0 AND 100), -- versement >= minimum
    pct_bas          REAL NOT NULL DEFAULT 8  CHECK (pct_bas  BETWEEN 0 AND 100), -- versement <  minimum
    date_application TEXT NOT NULL UNIQUE
);
