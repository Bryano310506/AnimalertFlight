PRAGMA foreign_keys = ON;

-- 1. Rôles
INSERT INTO roles (libelle) VALUES
    ('ADMINISTRATEUR'),
    ('GESTIONNAIRE'),
    ('SECRETAIRE'),
    ('CLIENT');

-- 2. Utilisateurs (mots de passe factices de test, à hasher avec password_hash() en vrai)
INSERT INTO utilisateur (username, email, password, id_role) VALUES
    ('admin_veto', 'admin@clinique-veto.mg', '$2y$10$exempleHashAdmin12345678901234567890', 1),
    ('gestion_nina', 'nina.gestion@clinique-veto.mg', '$2y$10$exempleHashGestion1234567890123456', 2),
    ('dr_rakoto', 'dr.rakoto@clinique-veto.mg', '$2y$10$exempleHashVeto123456789012345678', 3),
    ('secretaire_lea', 'lea.accueil@clinique-veto.mg', '$2y$10$exempleHashSecretaire123456789012', 3),
    ('client_soary', 'soary.randria@exemple.mg', '$2y$10$exempleHashClient123456789012345', 4);

-- 3. Vétérinaire & Gestionnaire
INSERT INTO veterinaire (id_utilisateur) VALUES (3);
INSERT INTO gestionnaire (id_utilisateur) VALUES (2);

-- 4. Clients & Propriétaires
INSERT INTO client (nom, email, telephone, adresse) VALUES
    ('Soary Randria', 'soary.randria@exemple.mg', '034 12 345 67', 'Ivandry, Antananarivo'),
    ('Tiana Rabe', 'tiana.rabe@exemple.mg', '032 98 765 43', 'Analakely, Antananarivo'),
    ('Hery Andriamahefa', 'hery.a@exemple.mg', '033 55 443 22', 'Ambohimanarina, Antananarivo');

INSERT INTO proprietaire (id_client) VALUES
    (1),
    (2);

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

-- 7. Consultations, Ordonnances & Lignes d'ordonnance
INSERT INTO consultation (id_proprietaire, id_animal, id_veterinaire, date_consultation, description, prix) VALUES
    (1, 1, 1, '2026-12-05 09:30:00', 'Contrôle annuel et rappel vaccin', 25000.00);

INSERT INTO ordonnance (id_consultation, date_ordonnance) VALUES
    (1, '2026-12-05 09:45:00');

INSERT INTO ordonnance_ligne (id_ordonnance, id_produit, quantite, description, prix_unitaire) VALUES
    (1, 2, 1, '1 dose à administrer', 35000.00),
    (1, 4, 1, 'À poser dès aujourd''hui', 18000.00);

-- 8. Statuts de commande, Commandes & Lignes de commande
INSERT INTO statut_commande (libelle) VALUES
    ('EN_ATTENTE'),
    ('EN_COURS'),
    ('TERMINEE'),
    ('ANNULEE');

INSERT INTO commande (reference, id_client, id_gestionnaire, id_statut, remarques, date_commande) VALUES
    ('CMD-2026-0001', 1, 1, 3, 'Retrait au comptoir effectué', '2026-12-05 10:15:00'),
    ('CMD-2026-0002', 3, 1, 1, 'Livraison prévue demain matin', '2026-12-07 14:20:00');

INSERT INTO commande_ligne (id_commande, id_produit, quantite, prix_unitaire) VALUES
    (1, 3, 1, 48000.00),
    (1, 4, 1, 18000.00),
    (2, 3, 2, 48000.00);