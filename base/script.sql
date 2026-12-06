PRAGMA foreign_keys = ON;

CREATE TABLE utilisateur (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    firebase_uid TEXT UNIQUE,
    username TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    password TEXT NOT NULL,
    cree_le TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE proprietaire (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_user INTEGER NOT NULL UNIQUE REFERENCES utilisateur(id) ON DELETE CASCADE
);

CREATE TABLE espece (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL UNIQUE
);

CREATE TABLE race (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_espece INTEGER NOT NULL REFERENCES espece(id),
    nom TEXT NOT NULL,
    poids_moyen NUMERIC(6,2),
    UNIQUE (id_espece, nom)
);

CREATE TABLE sexe (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT
);

CREATE TABLE animal (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_race INTEGER NOT NULL REFERENCES race(id),
    id_sexe INTEGER REFERENCES sexe(id),
    nom TEXT NOT NULL,
    couleur TEXT,
    description TEXT,
    photo_url TEXT
);

CREATE TABLE proprietaire_animal (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_proprietaire INTEGER NOT NULL REFERENCES proprietaire(id) ON DELETE CASCADE,
    id_animal INTEGER NOT NULL REFERENCES animal(id) ON DELETE CASCADE,
    date_debut TEXT NOT NULL DEFAULT CURRENT_DATE,
    est_actuel INTEGER NOT NULL DEFAULT 1,
    UNIQUE (id_proprietaire, id_animal)
);

CREATE TABLE status (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL
);

CREATE TABLE perte_animaux (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_animal INTEGER NOT NULL REFERENCES animal(id),
    id_proprietaire INTEGER NOT NULL REFERENCES proprietaire(id),
    id_status INTEGER NOT NULL REFERENCES status(id),
    date_perdu TEXT NOT NULL,
    lieu_perdu TEXT NOT NULL,
    description TEXT,
    recompense NUMERIC(12,2) DEFAULT 0,
    cree_le TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE decouverte_animaux (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_perte INTEGER NOT NULL REFERENCES perte_animaux(id) ON DELETE CASCADE,
    id_user INTEGER NOT NULL REFERENCES utilisateur(id),
    date_trouve TEXT NOT NULL,
    lieu_trouve TEXT NOT NULL,
    commentaire TEXT,
    numero_telephone TEXT NOT NULL,
    cree_le TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);