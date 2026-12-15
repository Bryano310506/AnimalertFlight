PRAGMA foreign_keys = ON;

-- =====================================================
-- 1. UTILISATEURS ET ROLES
-- =====================================================

CREATE TABLE roles(
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL
);
-- Veterinaire, Administrateur, Secretaire, Client

CREATE TABLE utilisateur (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username TEXT NOT NULL UNIQUE,
    email TEXT NOT NULL UNIQUE,
    password TEXT NOT NULL,
    date_creation TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    old_email TEXT,
    email_verified_at TIMESTAMP NULL DEFAULT NULL,
    id_role INTEGER NOT NULL REFERENCES roles(id)
);

CREATE TABLE veterinaire (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_utilisateur INTEGER UNIQUE REFERENCES utilisateur(id) ON DELETE SET NULL
);

CREATE TABLE gestionnaire (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_utilisateur INTEGER UNIQUE REFERENCES utilisateur(id) ON DELETE SET NULL
);

-- =====================================================
-- 2. CLIENTS ET PROPRIETAIRES
-- =====================================================

CREATE TABLE statut_client(
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL UNIQUE
);

CREATE TABLE client (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    email TEXT NOT NULL,
    telephone TEXT,
    adresse TEXT,
    date_creation TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_statut INTEGER REFERENCES statut_client(id)
);

CREATE TABLE proprietaire (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_client INTEGER UNIQUE REFERENCES client(id) ON DELETE SET NULL
);

-- =====================================================
-- 3. ANIMAUX
-- =====================================================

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
    date_naissance TEXT,
    poids_actuel NUMERIC(6,2),
    description TEXT
);

CREATE TABLE proprietaire_animal (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_proprietaire INTEGER NOT NULL REFERENCES proprietaire(id) ON DELETE CASCADE,
    id_animal INTEGER NOT NULL REFERENCES animal(id) ON DELETE CASCADE,
    date_debut TEXT NOT NULL DEFAULT CURRENT_DATE,
    est_actuel INTEGER NOT NULL DEFAULT 1,
    UNIQUE (id_proprietaire, id_animal)
);

-- =====================================================
-- 4. PRODUITS
-- =====================================================

CREATE TABLE type_produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL UNIQUE
);
-- SOIN, ALIMENT, ACCESSOIRE, AUTRES

CREATE TABLE produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    code TEXT UNIQUE,
    nom TEXT NOT NULL,
    id_type_produit INTEGER NOT NULL REFERENCES type_produit(id),
    description TEXT,
    prix_unitaire NUMERIC(10,2) NOT NULL CHECK (prix_unitaire >= 0)
);

-- =====================================================
-- 5. CONSULTATIONS ET ORDONNANCES
-- =====================================================

CREATE TABLE consultation (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_proprietaire INTEGER NOT NULL REFERENCES proprietaire(id),
    id_animal INTEGER NOT NULL REFERENCES animal(id),
    id_veterinaire INTEGER NOT NULL REFERENCES veterinaire(id),
    date_consultation TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    description TEXT,
    prix NUMERIC(10,2) CHECK (prix >= 0)
);

CREATE TABLE ordonnance (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_consultation INTEGER NOT NULL REFERENCES consultation(id) ON DELETE CASCADE,
    date_ordonnance TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE ordonnance_ligne (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_ordonnance INTEGER NOT NULL REFERENCES ordonnance(id) ON DELETE CASCADE,
    id_produit INTEGER NOT NULL REFERENCES produit(id),
    quantite INTEGER NOT NULL CHECK (quantite > 0),
    description TEXT,
    prix_unitaire NUMERIC(10,2) NOT NULL CHECK (prix_unitaire >= 0),
    UNIQUE (id_ordonnance, id_produit)
);

-- =====================================================
-- 6. COMMANDES
-- =====================================================

CREATE TABLE statut_commande(
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL
);
-- 'EN_ATTENTE', 'EN_COURS', 'TERMINEE', 'ANNULEE'

CREATE TABLE commande (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    reference TEXT NOT NULL UNIQUE,
    id_client INTEGER NOT NULL REFERENCES client(id),
    id_gestionnaire INTEGER REFERENCES gestionnaire(id),
    id_statut INTEGER REFERENCES statut_commande(id),
    remarques TEXT,
    date_commande TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE commande_ligne (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_commande INTEGER NOT NULL REFERENCES commande(id) ON DELETE CASCADE,
    id_produit INTEGER NOT NULL REFERENCES produit(id),
    quantite INTEGER NOT NULL CHECK (quantite > 0),
    prix_unitaire NUMERIC(10,2) NOT NULL CHECK (prix_unitaire >= 0),
    UNIQUE (id_commande, id_produit)
);

SELECT COALESCE(SUM(quantite * prix_unitaire), 0) AS total
FROM commande_ligne
WHERE id_commande = 1;

CREATE TABLE password_reset_tokens (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_utilisateur INTEGER,
    email TEXT NOT NULL,
    token_hash TEXT NOT NULL,
    date_creation TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    date_expiration TEXT NOT NULL,
    date_utilisation TEXT DEFAULT NULL,
    FOREIGN KEY (id_utilisateur) REFERENCES utilisateur(id)
);


CREATE INDEX idx_password_reset_token_hash
ON password_reset_tokens(token_hash);

CREATE TABLE historique_statut_commande (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_commande INTEGER NOT NULL,
    ancien_id_statut INTEGER DEFAULT NULL,
    nouveau_id_statut INTEGER NOT NULL,
    id_utilisateur INTEGER DEFAULT NULL,
    date_changement TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (id_commande)
        REFERENCES commande(id) ON DELETE CASCADE,

    FOREIGN KEY (ancien_id_statut)
        REFERENCES statut_commande(id) ON DELETE SET NULL,

    FOREIGN KEY (nouveau_id_statut)
        REFERENCES statut_commande(id),

    FOREIGN KEY (id_utilisateur)
        REFERENCES utilisateur(id) ON DELETE SET NULL
);

CREATE INDEX idx_historique_commande
ON historique_statut_commande(id_commande, date_changement);

CREATE TABLE action (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    code TEXT NOT NULL UNIQUE,
    libelle TEXT NOT NULL UNIQUE
);

CREATE TABLE audit_log (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    table_name TEXT,
    action_id INTEGER NOT NULL REFERENCES action(id),
    old_values TEXT,
    new_values TEXT,
    description TEXT,
    changed_by INTEGER REFERENCES utilisateur(id),
    changed_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);