-- ============================================================
-- PORTAIL DE WORKFLOW DE VALIDATION MEDMILK
-- Script de création complète de la base de données
-- Compatible MySQL 5.7+ / MariaDB 10.2+
-- ============================================================
-- Utilisation : dans phpMyAdmin, créer une base nommée
-- "portail_medmilk" (interclassement utf8mb4_general_ci),
-- puis exécuter ce script en entier dans l'onglet SQL.
-- ============================================================

SET FOREIGN_KEY_CHECKS = 0;

-- ============================================================
-- 1. STRUCTURE DES TABLES
-- ============================================================

DROP TABLE IF EXISTS parametres_smtp;
DROP TABLE IF EXISTS delegations;
DROP TABLE IF EXISTS historique_statuts;
DROP TABLE IF EXISTS demandes;
DROP TABLE IF EXISTS circuits_validation;
DROP TABLE IF EXISTS regles_demandeur;
DROP TABLE IF EXISTS types_demande;
DROP TABLE IF EXISTS utilisateurs;
DROP TABLE IF EXISTS roles;

CREATE TABLE roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role_id INT NOT NULL,
    actif BOOLEAN NOT NULL DEFAULT TRUE,
    date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    derniere_connexion DATETIME NULL,
    cree_par INT NULL,
    modifie_par INT NULL,
    date_modification DATETIME NULL,
    FOREIGN KEY (role_id) REFERENCES roles(id),
    FOREIGN KEY (cree_par) REFERENCES utilisateurs(id),
    FOREIGN KEY (modifie_par) REFERENCES utilisateurs(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE types_demande (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE,
    description TEXT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE regles_demandeur (
    id INT AUTO_INCREMENT PRIMARY KEY,
    type_demande_id INT NOT NULL,
    role_id INT NOT NULL,
    condition_specifique VARCHAR(255) NULL,
    FOREIGN KEY (type_demande_id) REFERENCES types_demande(id),
    FOREIGN KEY (role_id) REFERENCES roles(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE circuits_validation (
    id INT AUTO_INCREMENT PRIMARY KEY,
    type_demande_id INT NOT NULL,
    ordre INT NOT NULL,
    role_id INT NOT NULL,
    section_concernee VARCHAR(100) NULL,
    FOREIGN KEY (type_demande_id) REFERENCES types_demande(id),
    FOREIGN KEY (role_id) REFERENCES roles(id),
    UNIQUE KEY uniq_ordre_par_type (type_demande_id, ordre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE demandes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    type_demande_id INT NOT NULL,
    demandeur_id INT NOT NULL,
    statut ENUM('soumise','en_validation','rejetee','validee','cloturee') NOT NULL DEFAULT 'soumise',
    etape_courante INT NOT NULL DEFAULT 0,
    donnees_json JSON NOT NULL,
    code_sage_x3 VARCHAR(100) NULL,
    pdf_path VARCHAR(255) NULL,
    cloture_par INT NULL,
    date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    date_cloture DATETIME NULL,
    FOREIGN KEY (type_demande_id) REFERENCES types_demande(id),
    FOREIGN KEY (demandeur_id) REFERENCES utilisateurs(id),
    FOREIGN KEY (cloture_par) REFERENCES utilisateurs(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE historique_statuts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    demande_id INT NOT NULL,
    utilisateur_id INT NOT NULL,
    etape_ordre INT NULL,
    section_concernee VARCHAR(100) NULL,
    action ENUM('soumis','valide','rejete','resoumis','cloture') NOT NULL,
    motif TEXT NULL,
    signature MEDIUMTEXT NULL,
    date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (demande_id) REFERENCES demandes(id),
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE delegations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    validateur_absent_id INT NOT NULL,
    remplacant_id INT NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    actif BOOLEAN NOT NULL DEFAULT TRUE,
    FOREIGN KEY (validateur_absent_id) REFERENCES utilisateurs(id),
    FOREIGN KEY (remplacant_id) REFERENCES utilisateurs(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE parametres_smtp (
    id INT PRIMARY KEY DEFAULT 1,
    smtp_host VARCHAR(150) NOT NULL,
    smtp_port INT NOT NULL,
    smtp_user VARCHAR(150) NOT NULL,
    smtp_pass VARCHAR(255) NOT NULL,
    smtp_from_name VARCHAR(150) NOT NULL,
    date_modification DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================
-- 2. DONNÉES DE RÉFÉRENCE — RÔLES
-- ============================================================

INSERT INTO roles (nom) VALUES
('Marketing'),
('Supply Chain'),
('Maintenance'),
('Qualité'),
('Achat'),
('Commercial'),
('Comptabilité et Finance'),
('Directeur Commercial'),
('Directeur Financier'),
('Amont Laitier'),
('Responsable Client'),
('Superviseur'),
('Service Informatique'),
('Administrateur');

-- ============================================================
-- 3. TYPES DE DEMANDE
-- ============================================================

INSERT INTO types_demande (nom, description) VALUES
('Article Produit Fini', 'Création d''un article produit fini avec validation sectionnelle'),
('Article MP/EMB/PDR/LABO/Autre', 'Matière première, emballage, produit de recharge, laboratoire ou autre'),
('Fournisseur Standard', 'Fournisseur local, import, groupe ou éleveur'),
('Fournisseur Amont Laitier', 'Producteur laitier'),
('Client', 'Client Dépositaire, CHR ou GMS — catégorie précisée dans le formulaire'),
('Tarif', 'Ligne(s) tarifaires par article');

-- ============================================================
-- 4. RÈGLES DEMANDEUR (qui peut soumettre chaque type)
-- ============================================================

-- Article Produit Fini : Marketing
INSERT INTO regles_demandeur (type_demande_id, role_id, condition_specifique)
SELECT td.id, r.id, NULL FROM types_demande td, roles r
WHERE td.nom = 'Article Produit Fini' AND r.nom = 'Marketing';

-- Article MP/EMB/PDR/LABO/Autre : plusieurs demandeurs selon condition
INSERT INTO regles_demandeur (type_demande_id, role_id, condition_specifique)
SELECT td.id, r.id, 'sous_type=MP,EMB' FROM types_demande td, roles r
WHERE td.nom = 'Article MP/EMB/PDR/LABO/Autre' AND r.nom = 'Supply Chain';

INSERT INTO regles_demandeur (type_demande_id, role_id, condition_specifique)
SELECT td.id, r.id, 'sous_type=PDR' FROM types_demande td, roles r
WHERE td.nom = 'Article MP/EMB/PDR/LABO/Autre' AND r.nom = 'Maintenance';

INSERT INTO regles_demandeur (type_demande_id, role_id, condition_specifique)
SELECT td.id, r.id, 'sous_type=LABO' FROM types_demande td, roles r
WHERE td.nom = 'Article MP/EMB/PDR/LABO/Autre' AND r.nom = 'Qualité';

INSERT INTO regles_demandeur (type_demande_id, role_id, condition_specifique)
SELECT td.id, r.id, 'sous_type=Autre' FROM types_demande td, roles r
WHERE td.nom = 'Article MP/EMB/PDR/LABO/Autre' AND r.nom = 'Service Informatique';

INSERT INTO regles_demandeur (type_demande_id, role_id, condition_specifique)
SELECT td.id, r.id, 'sous_type=Autre' FROM types_demande td, roles r
WHERE td.nom = 'Article MP/EMB/PDR/LABO/Autre' AND r.nom = 'Marketing';

-- Fournisseur Standard : Achat
INSERT INTO regles_demandeur (type_demande_id, role_id, condition_specifique)
SELECT td.id, r.id, NULL FROM types_demande td, roles r
WHERE td.nom = 'Fournisseur Standard' AND r.nom = 'Achat';

-- Fournisseur Amont Laitier
INSERT INTO regles_demandeur (type_demande_id, role_id, condition_specifique)
SELECT td.id, r.id, NULL FROM types_demande td, roles r
WHERE td.nom = 'Fournisseur Amont Laitier' AND r.nom = 'Amont Laitier';

-- Client (Dépositaire / CHR / GMS regroupés)
INSERT INTO regles_demandeur (type_demande_id, role_id, condition_specifique)
SELECT td.id, r.id, NULL FROM types_demande td, roles r
WHERE td.nom = 'Client' AND r.nom = 'Responsable Client';

-- Tarif : Superviseur
INSERT INTO regles_demandeur (type_demande_id, role_id, condition_specifique)
SELECT td.id, r.id, NULL FROM types_demande td, roles r
WHERE td.nom = 'Tarif' AND r.nom = 'Superviseur';

-- ============================================================
-- 5. CIRCUITS DE VALIDATION
-- ============================================================

-- Article Produit Fini : 4 étapes sectionnelles
INSERT INTO circuits_validation (type_demande_id, ordre, role_id, section_concernee)
SELECT td.id, 1, r.id, 'Colisage' FROM types_demande td, roles r
WHERE td.nom = 'Article Produit Fini' AND r.nom = 'Supply Chain';

INSERT INTO circuits_validation (type_demande_id, ordre, role_id, section_concernee)
SELECT td.id, 2, r.id, 'Tarifs' FROM types_demande td, roles r
WHERE td.nom = 'Article Produit Fini' AND r.nom = 'Commercial';

INSERT INTO circuits_validation (type_demande_id, ordre, role_id, section_concernee)
SELECT td.id, 3, r.id, 'Nomenclature des composants' FROM types_demande td, roles r
WHERE td.nom = 'Article Produit Fini' AND r.nom = 'Qualité';

INSERT INTO circuits_validation (type_demande_id, ordre, role_id, section_concernee)
SELECT td.id, 4, r.id, 'Compta générale' FROM types_demande td, roles r
WHERE td.nom = 'Article Produit Fini' AND r.nom = 'Comptabilité et Finance';

-- Article MP/EMB/PDR/LABO/Autre : Achat -> Comptabilité et Finance
INSERT INTO circuits_validation (type_demande_id, ordre, role_id, section_concernee)
SELECT td.id, 1, r.id, NULL FROM types_demande td, roles r
WHERE td.nom = 'Article MP/EMB/PDR/LABO/Autre' AND r.nom = 'Achat';

INSERT INTO circuits_validation (type_demande_id, ordre, role_id, section_concernee)
SELECT td.id, 2, r.id, NULL FROM types_demande td, roles r
WHERE td.nom = 'Article MP/EMB/PDR/LABO/Autre' AND r.nom = 'Comptabilité et Finance';

-- Fournisseur Standard : Comptabilité et Finance uniquement
INSERT INTO circuits_validation (type_demande_id, ordre, role_id, section_concernee)
SELECT td.id, 1, r.id, NULL FROM types_demande td, roles r
WHERE td.nom = 'Fournisseur Standard' AND r.nom = 'Comptabilité et Finance';

-- Fournisseur Amont Laitier : AUCUNE étape (circuit à 0 étape, volontairement vide)

-- Client : Directeur Commercial -> Directeur Financier
INSERT INTO circuits_validation (type_demande_id, ordre, role_id, section_concernee)
SELECT td.id, 1, r.id, NULL FROM types_demande td, roles r
WHERE td.nom = 'Client' AND r.nom = 'Directeur Commercial';

INSERT INTO circuits_validation (type_demande_id, ordre, role_id, section_concernee)
SELECT td.id, 2, r.id, NULL FROM types_demande td, roles r
WHERE td.nom = 'Client' AND r.nom = 'Directeur Financier';

-- Tarif : AUCUNE étape pour l'instant — à paramétrer par l'administrateur
-- depuis l'écran "Circuits" du portail (Administration > Circuits).

-- ============================================================
-- 6. PARAMÈTRES SMTP (modifiables ensuite depuis Administration > Paramètres)
-- ============================================================

INSERT INTO parametres_smtp (id, smtp_host, smtp_port, smtp_user, smtp_pass, smtp_from_name)
VALUES (1, 'smtp.office365.com', 587, 'a-completer@medmilk.ma', 'a-completer', 'Portail de validation MEDMILK');

-- ============================================================
-- 7. UTILISATEURS DE TEST
-- ============================================================
-- Mot de passe pour TOUS les comptes ci-dessous : password123
-- (hash bcrypt précalculé, compatible password_verify() de PHP)

INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role_id) VALUES
('Admin', 'Système', 'admin@medmilk.ma', '$2b$12$MuKpVgWQVS3ljHV8SNanFumtv5wwoyun1/2jyOcRbIpxOHI.JjcWC',
 (SELECT id FROM roles WHERE nom = 'Administrateur'));

INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role_id) VALUES
('Alaoui', 'Sara', 'marketing@medmilk.ma', '$2b$12$MuKpVgWQVS3ljHV8SNanFumtv5wwoyun1/2jyOcRbIpxOHI.JjcWC',
 (SELECT id FROM roles WHERE nom = 'Marketing')),
('Benali', 'Youssef', 'supplychain@medmilk.ma', '$2b$12$MuKpVgWQVS3ljHV8SNanFumtv5wwoyun1/2jyOcRbIpxOHI.JjcWC',
 (SELECT id FROM roles WHERE nom = 'Supply Chain')),
('Cherkaoui', 'Nadia', 'commercial@medmilk.ma', '$2b$12$MuKpVgWQVS3ljHV8SNanFumtv5wwoyun1/2jyOcRbIpxOHI.JjcWC',
 (SELECT id FROM roles WHERE nom = 'Commercial')),
('Idrissi', 'Karim', 'qualite@medmilk.ma', '$2b$12$MuKpVgWQVS3ljHV8SNanFumtv5wwoyun1/2jyOcRbIpxOHI.JjcWC',
 (SELECT id FROM roles WHERE nom = 'Qualité')),
('Fassi', 'Leila', 'compta@medmilk.ma', '$2b$12$MuKpVgWQVS3ljHV8SNanFumtv5wwoyun1/2jyOcRbIpxOHI.JjcWC',
 (SELECT id FROM roles WHERE nom = 'Comptabilité et Finance')),
('Tazi', 'Omar', 'achat@medmilk.ma', '$2b$12$MuKpVgWQVS3ljHV8SNanFumtv5wwoyun1/2jyOcRbIpxOHI.JjcWC',
 (SELECT id FROM roles WHERE nom = 'Achat')),
('Ouazzani', 'Rachid', 'dircommercial@medmilk.ma', '$2b$12$MuKpVgWQVS3ljHV8SNanFumtv5wwoyun1/2jyOcRbIpxOHI.JjcWC',
 (SELECT id FROM roles WHERE nom = 'Directeur Commercial')),
('Sefrioui', 'Malika', 'dirfinancier@medmilk.ma', '$2b$12$MuKpVgWQVS3ljHV8SNanFumtv5wwoyun1/2jyOcRbIpxOHI.JjcWC',
 (SELECT id FROM roles WHERE nom = 'Directeur Financier')),
('Zahidi', 'Hassan', 'amontlaitier@medmilk.ma', '$2b$12$MuKpVgWQVS3ljHV8SNanFumtv5wwoyun1/2jyOcRbIpxOHI.JjcWC',
 (SELECT id FROM roles WHERE nom = 'Amont Laitier')),
('Naciri', 'Fatima', 'client@medmilk.ma', '$2b$12$MuKpVgWQVS3ljHV8SNanFumtv5wwoyun1/2jyOcRbIpxOHI.JjcWC',
 (SELECT id FROM roles WHERE nom = 'Responsable Client')),
('Amrani', 'Bilal', 'superviseur@medmilk.ma', '$2b$12$MuKpVgWQVS3ljHV8SNanFumtv5wwoyun1/2jyOcRbIpxOHI.JjcWC',
 (SELECT id FROM roles WHERE nom = 'Superviseur')),
('Radi', 'Yassine', 'informatique@medmilk.ma', '$2b$12$MuKpVgWQVS3ljHV8SNanFumtv5wwoyun1/2jyOcRbIpxOHI.JjcWC',
 (SELECT id FROM roles WHERE nom = 'Service Informatique'));

-- ============================================================
-- FIN DU SCRIPT
-- ============================================================
