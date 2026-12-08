PRAGMA foreign_keys = ON;

-- 1. Rôles
INSERT INTO roles (libelle) VALUES
    ('ADMINISTRATEUR'),
    ('GESTIONNAIRE'),
    ('VETERINAIRE'),
    ('VISITEUR');

INSERT INTO utilisateur (username, email, password, id_role) VALUES
    ('admin', 'admin@animalert.mg', '$2y$10$BcLDaOfejG1N5ZrxKxwU2O/U8LUa0f87iGM1Z/MCT5PQ1WN4FDN0y', 1);

-- 4. Clients & Propriétaires
INSERT INTO client (nom, email, telephone, adresse) VALUES
    ('Soary Randria', 'soary.randria@exemple.mg', '034 12 345 67', 'Ivandry, Antananarivo'),
    ('Tiana Rabe', 'tiana.rabe@exemple.mg', '032 98 765 43', 'Analakely, Antananarivo'),
    ('Hery Andriamahefa', 'hery.a@exemple.mg', '033 55 443 22', 'Ambohimanarina, Antananarivo');

INSERT INTO proprietaire (id_client) VALUES
    (1),
    (2),
    (3);

-- 5. Espèces, Races, Sexes, Animaux et liens Propriétaire-Animal
INSERT INTO espece (libelle) VALUES
    ('Chien'),
    ('Chat');

INSERT INTO race (id_espece, nom, poids_moyen) VALUES
    (1, 'Berger Australien', 24.00),
    (1, 'Bâtard / Croisé', 15.50),
    (2, 'Européen', 4.20);

INSERT INTO sexe (libelle) VALUES
    ('Mâle'),
    ('Femelle');

INSERT INTO animal (id_race, id_sexe, nom, couleur, date_naissance, poids_actuel, description) VALUES
    (1, 1, 'Rex', 'Noir et feu', '2023-05-10', 23.40, 'Chien actif, à jour de vaccins'),
    (3, 2, 'Minette', 'Tigrée grise', '2024-02-18', 3.90, 'Chatte d''intérieur');

INSERT INTO proprietaire_animal (id_proprietaire, id_animal, date_debut, est_actuel) VALUES
    (1, 1, '2023-06-01', 1),
    (2, 2, '2024-03-01', 1);

-- 6. Types de produits & Produits / Soins
INSERT INTO type_produit (libelle) VALUES
    ('SOIN'),
    ('ALIMENT'),
    ('ACCESSOIRE'),
    ('AUTRES');

INSERT INTO produit (code, nom, id_type_produit, description, prix_unitaire) VALUES
    ('SOIN-001', 'Consultation générale', 1, 'Examen clinique complet de l''animal', 25000.00),
    ('SOIN-002', 'Vaccin antirabique', 1, 'Injection + carnet sanitaire', 35000.00),
    ('ALIM-001', 'Croquettes chien adulte 3kg', 2, 'Sac 3 kg formule équilibre', 48000.00),
    ('ACC-001', 'Collier anti-puces', 3, 'Protection longue durée', 18000.00);

-- 8. Statuts de commande, Commandes & Lignes de commande
INSERT INTO statut_commande (libelle) VALUES
    ('EN_ATTENTE'),
    ('EN_COURS'),
    ('TERMINEE'),
    ('ANNULEE');

INSERT INTO statut_client (libelle)
VALUES
    ('ACTIF'),
    ('NON_ACTIF');

UPDATE client
SET id_statut = (SELECT id FROM statut_client WHERE libelle = 'ACTIF')
WHERE id_statut IS NULL;