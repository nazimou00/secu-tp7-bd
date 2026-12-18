CREATE DATABASE IF NOT EXISTS db_persons CHARACTER SET utf8mb4;
USE db_persons;

CREATE TABLE IF NOT EXISTS person (
    id INT PRIMARY KEY,
    nom VARCHAR(20),
    prenom VARCHAR(20),
    points FLOAT
);

DELETE FROM person;

INSERT INTO person (id, nom, prenom, points) VALUES
(1, 'nom1', 'prenom1', 5),
(2, 'nom2', 'prenom2', 10),
(3, 'nom3', 'prenom3', 15);