-- Exo 3 : lancer MySQL depuis le terminal de Codespaces
-- Exo 4 : création de la base
CREATE DATABASE IF NOT EXISTS db_persons CHARACTER SET utf8mb4;

-- Exo 5 : liste des bases
SHOW DATABASES;

-- Exo 6 : création de la table
USE db_persons;

CREATE TABLE IF NOT EXISTS person (
    id INT PRIMARY KEY,
    nom VARCHAR(20),
    prenom VARCHAR(20),
    points FLOAT
);

-- Exo 7 : liste des tables
SHOW TABLES;

-- Exo 8 : lecture d'une table système
SELECT table_name
FROM information_schema.partitions
LIMIT 5;

-- Exo 9 : structure de la table
DESCRIBE person;

-- Exo 10 : CRUD
INSERT IGNORE INTO person VALUES (1, 'nom1', 'prenom1', 5);
INSERT IGNORE INTO person VALUES (2, 'nom2', 'prenom2', 10);
INSERT IGNORE INTO person VALUES (3, 'nom3', 'prenom3', 15);

SELECT * FROM person;
SELECT nom, prenom FROM person;

DELETE FROM person WHERE id = 2;

UPDATE person SET points = 18 WHERE id = 1;

SELECT * FROM person;

-- Exo 11 : gestion de la base de données depuis le terminal MySQL de Codespaces