-- ============================================
-- FICHIER SQL : creation_base.sql
-- À exécuter UNE SEULE FOIS dans phpMyAdmin
-- ============================================

-- Étape 1 : Créer la base de données
CREATE DATABASE IF NOT EXISTS tp_fichiers;

-- Étape 2 : Sélectionner la base
USE tp_fichiers;

-- Étape 3 : Créer la table pour stocker les fichiers
CREATE TABLE IF NOT EXISTS fichiers (
    id          INT AUTO_INCREMENT PRIMARY KEY,  -- Numéro unique automatique
    nom_original VARCHAR(255) NOT NULL,          -- Nom du fichier tel qu'uploadé
    nom_serveur  VARCHAR(255) NOT NULL,          -- Nom unique sur le serveur
    chemin       VARCHAR(255) NOT NULL,          -- Chemin d'accès au fichier
    type_mime    VARCHAR(100) NOT NULL,          -- Type du fichier (image/jpeg etc.)
    taille       INT NOT NULL,                   -- Taille en octets
    date_upload  DATETIME DEFAULT NOW()          -- Date d'envoi automatique
);
