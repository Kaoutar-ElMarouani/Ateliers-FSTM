-- =====================================================================
-- Application « Ateliers FSTM »
-- Script de création de la base, des tables, des données de test
-- et du compte utilisé par l'application.
--
-- À exécuter dans phpMyAdmin (onglet SQL), connecté avec root.
-- Le script peut être réexécuté : il recrée la base à chaque exécution.
-- =====================================================================

DROP DATABASE IF EXISTS ateliers_db;
CREATE DATABASE ateliers_db
    CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE ateliers_db;

-- ---------------------------------------------------------------------
-- Table des ateliers
-- La colonne « inscrits » contient le nombre d'étudiants inscrits.
-- ---------------------------------------------------------------------
CREATE TABLE ateliers (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    titre      VARCHAR(100) NOT NULL,
    animateur  VARCHAR(60)  NOT NULL,
    capacite   INT          NOT NULL,
    inscrits   INT          NOT NULL DEFAULT 0
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Table des inscriptions
-- ---------------------------------------------------------------------
CREATE TABLE inscriptions (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    atelier_id  INT          NOT NULL,
    nom         VARCHAR(60)  NOT NULL,
    email       VARCHAR(100) NOT NULL,
    FOREIGN KEY (atelier_id) REFERENCES ateliers(id)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Données de test
-- Pour chaque atelier, « inscrits » est égal au nombre de lignes
-- correspondantes dans la table inscriptions.
-- ---------------------------------------------------------------------
INSERT INTO ateliers (id, titre, animateur, capacite, inscrits) VALUES
    (1, 'Initiation à Git et GitHub',     'Mme Benali',  20, 2),
    (2, 'Premiers pas avec Docker',       'M. Idrissi',  15, 1),
    (3, 'Sécurité des applications Web',  'Mme Tazi',     3, 3),
    (4, 'Rédiger un CV technique',        'M. Kabbaj',   25, 0);

INSERT INTO inscriptions (atelier_id, nom, email) VALUES
    (1, 'Sara Alami',      'sara.alami@example.com'),
    (1, 'Yassir Bennani',  'yassir.bennani@example.com'),
    (2, 'Omar Fassi',      'omar.fassi@example.com'),
    (3, 'Salma Ouazzani',  'salma.ouazzani@example.com'),
    (3, 'Karim Lahlou',    'karim.lahlou@example.com'),
    (3, 'Nadia Chraibi',   'nadia.chraibi@example.com');

-- ---------------------------------------------------------------------
-- Compte réservé à l'application (pas d'utilisation de root en PHP)
-- ---------------------------------------------------------------------
CREATE USER IF NOT EXISTS 'ateliers_user'@'localhost'
    IDENTIFIED BY 'ateliers_pass';
GRANT SELECT, INSERT, UPDATE, DELETE
    ON ateliers_db.* TO 'ateliers_user'@'localhost';
FLUSH PRIVILEGES;
