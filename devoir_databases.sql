-- Création de la base de données pour Devoir_1
CREATE DATABASE IF NOT EXISTS devoir_1;
USE devoir_1;

-- Création de la table pour les inscrits
CREATE TABLE IF NOT EXISTS inscrits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL,
    prenom VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    specialite VARCHAR(255),
    sexe ENUM('M', 'F', 'A') NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL
);

-- Création de la base de données pour todo_app_mvc
CREATE DATABASE IF NOT EXISTS todo_app;
USE todo_app;

-- Création de la table pour les tâches
CREATE TABLE IF NOT EXISTS taches (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    description TEXT,
    fichier VARCHAR(255),
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
