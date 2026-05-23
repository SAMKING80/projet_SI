CREATE DATABASE IF NOT EXISTS scolarite_archives CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE scolarite_archives;

-- 1. Table des Utilisateurs
CREATE TABLE utilisateurs (
    id_utilisateur INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('admin', 'scolarite', 'archiviste') NOT NULL
) ENGINE=InnoDB;

-- 2. Table du Référentiel / Tableau de Gestion (Règles métiers)
CREATE TABLE categories_tableau_gestion (
    id_categorie INT AUTO_INCREMENT PRIMARY KEY,
    code_categorie VARCHAR(20) UNIQUE NOT NULL, -- Ex: 'COPIE_EXAM', 'PV_DELIB'
    libelle VARCHAR(150) NOT NULL,
    dua_courante INT NOT NULL,                  -- Durée d'utilité en âge courant (en années)
    dua_intermediaire INT NOT NULL,              -- Durée d'utilité en âge intermédiaire (en années)
    sort_final ENUM('Conservation', 'Destruction') NOT NULL
) ENGINE=InnoDB;

-- 3. Table des Bordereaux de Versement (Transferts de responsabilité)
CREATE TABLE bordereaux_versement (
    id_bordereau INT AUTO_INCREMENT PRIMARY KEY,
    numero_bordereau VARCHAR(50) UNIQUE NOT NULL, -- Ex: 'VER-2026-001'
    date_versement DATETIME DEFAULT CURRENT_TIMESTAMP,
    id_utilisateur INT,
    FOREIGN KEY (id_utilisateur) REFERENCES utilisateurs(id_utilisateur) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 4. Table des Documents
CREATE TABLE documents (
    id_document INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    date_creation DATE NOT NULL,
    statut_age ENUM('Courant', 'Intermediaire', 'Definitif', 'A_Detruire') DEFAULT 'Courant',
    emplacement_physique VARCHAR(150) DEFAULT 'Bureau Scolarité',
    id_categorie INT NOT NULL,
    id_bordereau INT DEFAULT NULL,
    FOREIGN KEY (id_categorie) REFERENCES categories_tableau_gestion(id_categorie),
    FOREIGN KEY (id_bordereau) REFERENCES bordereaux_versement(id_bordereau) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Table pour tracer les activités des agents(logs)
CREATE TABLE logs_activites (
    id_log INT AUTO_INCREMENT PRIMARY KEY,
    id_utilisateur INT NULL,
    action_effectuee VARCHAR(255) NOT NULL,
    details TEXT NULL,
    date_action DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_utilisateur) REFERENCES utilisateurs(id_utilisateur) ON DELETE SET NULL
) ENGINE=InnoDB;

-- --- INSERTION DE DONNÉES DE TEST ---
INSERT INTO utilisateurs (nom, email, mot_de_passe, role) VALUES 
('Jean Archiviste', 'jean@ecole.com', 'hash_password_ici', 'archiviste');

INSERT INTO categories_tableau_gestion (code_categorie, libelle, dua_courante, dua_intermediaire, sort_final) VALUES
('COPIE_EXAM', 'Copies d\'examens étudiants', 1, 0, 'Destruction'),
('PV_DELIB', 'Procès-Verbaux de délibération de jurys', 5, 45, 'Conservation'),
('DOSSIER_INSCR', 'Dossiers individuels d\'inscription', 2, 8, 'Destruction');

-- Documents de test pour simuler les calculs de DUA
INSERT INTO documents (titre, date_creation, statut_age, id_categorie) VALUES
('PV Master 1 - Session Juin 2020', '2020-06-15', 'Courant', 2),  -- Devrait passer en Intermédiaire (Car > 5 ans)
('Copies Examen Math L1 - Janvier 2025', '2025-01-10', 'Courant', 1), -- Reste Courant
('Dossier Inscription - Martin Émile 2015', '2015-09-01', 'Courant', 3); -- Devrait être A_Detruire (Car > 2+8 ans)


--USE scolarite_archives;

-- Insertion des catégories de base avec leurs règles de DUA respectives
INSERT INTO categories_tableau_gestion (code_categorie, libelle, dua_courante, dua_intermediaire, sort_final) 
VALUES
('COPIE_EXAM', 'Copies d\'examens et devoirs étudiants', 1, 0, 'Destruction'),
('PV_DELIB', 'Procès-Verbaux de délibération de jurys (Diplômes)', 5, 45, 'Conservation'),
('DOSSIER_INSCR', 'Dossiers individuels d\'inscription des élèves', 2, 8, 'Destruction'),
('REG_NOTES', 'Registres annuels des notes et résultats', 10, 40, 'Conservation'),
('CH_STAGE', 'Conventions et rapports de stages', 1, 4, 'Destruction')
ON DUPLICATE KEY UPDATE libelle=VALUES(libelle);
