CREATE DATABASE gestion_petitions;
USE gestion_petitions;

-- Table Utilisateur
CREATE TABLE utilisateur (
    idU INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    pays VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    email_verifie BOOLEAN DEFAULT FALSE,
    token_verif VARCHAR(255),
    token_reset VARCHAR(255),
    token_reset_expiration DATETIME,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Table Petition
CREATE TABLE petition (
    idP INT PRIMARY KEY AUTO_INCREMENT,
    titreP VARCHAR(255) NOT NULL,
    descriptionP TEXT NOT NULL,
    dateAjoutP DATETIME DEFAULT CURRENT_TIMESTAMP,
    dateFinP DATETIME,
    idU INT,
    FOREIGN KEY (idU) REFERENCES utilisateur(idU) ON DELETE SET NULL
);

-- Table Signature
CREATE TABLE signature (
    idS INT PRIMARY KEY AUTO_INCREMENT,
    idP INT,
    idU INT,
    dateS DATE DEFAULT CURRENT_DATE,
    heureS TIME DEFAULT CURRENT_TIME,
    FOREIGN KEY (idP) REFERENCES petition(idP) ON DELETE CASCADE,
    FOREIGN KEY (idU) REFERENCES utilisateur(idU) ON DELETE CASCADE
);
