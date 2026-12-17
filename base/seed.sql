PRAGMA foreign_keys = ON;

-- 1. Rôles
INSERT INTO roles (libelle) VALUES
    ('ADMINISTRATEUR'),
    ('GESTIONNAIRE'),
    ('VETERINAIRE'),
    ('VISITEUR');

INSERT INTO utilisateur (username, email, password, id_role) VALUES
    ('admin', 'admin@animalert.mg', '$2y$10$BcLDaOfejG1N5ZrxKxwU2O/U8LUa0f87iGM1Z/MCT5PQ1WN4FDN0y', 1);



INSERT INTO statut_client (libelle)
VALUES
('ACTIF'),
('NON_ACTIF');

-- 4. Clients & Propriétaires
INSERT INTO client (nom, email, telephone, adresse, id_statut) VALUES
    ('Soary Randria', 'soary.randria@exemple.mg', '034 12 345 67', 'Ivandry, Antananarivo', 1),
    ('Tiana Rabe', 'tiana.rabe@exemple.mg', '032 98 765 43', 'Analakely, Antananarivo', 1),
    ('Hery Andriamahefa', 'hery.a@exemple.mg', '033 55 443 22', 'Ambohimanarina, Antananarivo', 1),
    ('Miora Rakoto', 'miora.rakoto@exemple.mg', '033 11 223 44', 'Andraharo, Antananarivo', 1),
    ('Faly Rasoanaivo', 'faly.rasoanaivo@exemple.mg', '033 22 334 55', 'Tanjaka, Antananarivo', 1),
    ('Noro Raveloson', 'noro.raveloson@exemple.mg', '033 33 445 66', 'Ambatomanga, Antananarivo', 1),
    ('Lala Rasoarimalala', 'lala.rasoarimalala@exemple.mg', '033 44 556 77', 'Ankavandra, Antananarivo', 1),
    ('Mamy Rasoanandrasana', 'mamy.rasoanandrasana@exemple.mg', '033 55 667 88', 'Ankavandra, Antananarivo', 1);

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

INSERT INTO produit (code, nom, id_type_produit, description, prix_unitaire, seuil_alerte) VALUES
    ('SOIN-001', 'Consultation générale', 1, 'Examen clinique complet de l''animal', 25000.00, 0),
    ('SOIN-002', 'Vaccin antirabique', 1, 'Injection + carnet sanitaire', 35000.00, 10),
    ('ALIM-001', 'Croquettes chien adulte 3kg', 2, 'Sac 3 kg formule équilibre', 48000.00, 5),
    ('ACC-001', 'Collier anti-puces', 3, 'Protection longue durée', 18000.00, 5),
    ('AUT-001', 'Shampoing pour chien', 4, 'Shampoing doux pour pelage', 15000.00, 6),
    ('ALIM-002', 'Pâtée chat 400g', 2, 'Aliment complet pour chat adulte', 12000.00, 10),
    ('ACC-002', 'Laisse pour chien', 3, 'Laisse en nylon résistante', 22000.00, 4),
    ('SOIN-003', 'Détartrage dentaire', 1, 'Nettoyage complet des dents de l''animal', 60000.00, 0),
    ('ALIM-003', 'Croquettes chat stérilisé 2kg', 2, 'Formule adaptée aux chats stérilisés', 45000.00, 5),
    ('ACC-003', 'Cage de transport pour chat', 3, 'Cage légère et sécurisée pour le transport', 75000.00, 2),
    ('AUT-002', 'Brosse pour chien', 4, 'Brosse douce pour le pelage du chien', 12000.00, 4),
    ('SOIN-004', 'Analyse sanguine complète', 1, 'Analyse complète du sang de l''animal', 80000.00, 0),
    ('ALIM-004', 'Friandises pour chien 500g', 2, 'Friandises savoureuses pour chien', 25000.00, 8),
    ('ACC-004', 'Gamelle en acier inoxydable', 3, 'Gamelle durable et facile à nettoyer', 20000.00, 5),
    ('AUT-003', 'Ciseaux de toilettage pour chat', 4, 'Ciseaux adaptés pour le toilettage des chats', 30000.00, 3);

-- 7. Types de mouvement & Mouvements de stock
INSERT INTO type_mvt (libelle) VALUES
    ('ENTREE'),
    ('SORTIE');

INSERT INTO mouvement_stock (id_produit, id_type_mvt, quantite, date_mouvement, description) VALUES
    (1, 1, 100, '2026-12-01 08:30:00', 'Capacité initiale de consultations'),
    (2, 1, 15,  '2026-12-01 09:00:00', 'Réception lot vaccins antirabiques'),
    (2, 2, 7,   '2026-12-10 14:15:00', 'Utilisations lors des consultations'),
    (3, 1, 20,  '2026-12-02 09:30:00', 'Approvisionnement croquettes chien 3kg'),
    (3, 2, 12,  '2026-12-12 11:00:00', 'Ventes comptoir'),
    (4, 1, 10,  '2026-12-02 10:00:00', 'Stock initial colliers anti-puces'),
    (4, 2, 6,   '2026-12-13 16:20:00', 'Sortie stock boutique'),
    (5, 1, 18,  '2026-12-03 08:45:00', 'Réception shampoings pour chien'),
    (5, 2, 5,   '2026-12-14 10:10:00', 'Ventes et toilettage'),
    (6, 1, 12,  '2026-12-03 09:15:00', 'Stock initial pâtée chat 400g'),
    (6, 2, 12,  '2026-12-15 17:00:00', 'Rupture suite aux ventes'),
    (7, 1, 15,  '2026-12-04 10:30:00', 'Approvisionnement laisses nylon'),
    (7, 2, 4,   '2026-12-14 15:30:00', 'Ventes boutique'),
    (8, 1, 50,  '2026-12-04 11:00:00', 'Dotation actes détartrage'),
    (9, 1, 10,  '2026-12-05 08:30:00', 'Réception croquettes chat stérilisé 2kg'),
    (9, 2, 5,   '2026-12-15 12:40:00', 'Ventes comptoir'),
    (10, 1, 8,  '2026-12-05 09:45:00', 'Stock initial cages de transport'),
    (10, 2, 2,  '2026-12-11 13:20:00', 'Ventes boutique'),
    (11, 1, 10, '2026-12-06 09:00:00', 'Approvisionnement brosses pour chien'),
    (11, 2, 8,  '2026-12-16 11:50:00', 'Ventes et usage clinique'),
    (12, 1, 40, '2026-12-06 10:15:00', 'Dotation kits analyse sanguine'),
    (13, 1, 25, '2026-12-07 08:50:00', 'Réception friandises pour chien 500g'),
    (13, 2, 5,  '2026-12-15 16:05:00', 'Ventes comptoir'),
    (14, 1, 6,  '2026-12-07 09:30:00', 'Stock initial gamelles inox'),
    (14, 2, 6,  '2026-12-16 14:45:00', 'Épuisement du lot'),
    (15, 1, 10, '2026-12-08 10:00:00', 'Approvisionnement ciseaux de toilettage'),
    (15, 2, 3,  '2026-12-16 09:15:00', 'Usage toilettage');

-- 8. Statuts de commande, Commandes & Lignes de commande
INSERT INTO statut_commande (libelle) VALUES
    ('EN_ATTENTE'),
    ('EN_COURS'),
    ('TERMINEE'),
    ('ANNULEE');

UPDATE client
SET id_statut = (SELECT id FROM statut_client WHERE libelle = 'ACTIF')
WHERE id_statut IS NULL;

INSERT INTO action(code, libelle) VALUES
    ('INSERT', 'Insertion'),
    ('UPDATE', 'Mise à jour'),
    ('DELETE', 'Suppression'),
    ('CONNECT', 'Connexion');

INSERT INTO action(code, libelle) VALUES
    ('RESTORE', 'Restauration'),
    ('FORCE_DELETE', 'Suppression définitive');