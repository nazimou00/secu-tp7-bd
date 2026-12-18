<?php

// Cours chapitre 5, slides 80-82 : connexion à la base db_persons avec PDO
// Hôte, port, base, utilisateur root et mot de passe vide (TP7 page 2)

$pdo = new PDO(
    "mysql:host=localhost;port=3306;dbname=db_persons;charset=utf8mb4",
    "root",
    ""
);

// Slide 82 : les erreurs SQL sont signalées par des exceptions

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// TP7 exercice 13 : récupération des données POST

$nom = $_POST["valNom"];
$prenom = $_POST["valPrenom"];
$points = $_POST["valPoints"];

// Cours chapitre 5, slides 90-93
// INSERT ajoute une ligne
// La table n'a pas d'AUTO_INCREMENT : id = plus grand id + 1

$sql = "INSERT INTO person (id, nom, prenom, points)
        SELECT COALESCE(MAX(id), 0) + 1, :nom, :prenom, :points
        FROM person";

// Préparation de la requête

$stmt = $pdo->prepare($sql);

// Exécution avec les valeurs récupérées

$stmt->execute([
    ":nom" => $nom,
    ":prenom" => $prenom,
    ":points" => $points
]);

// Cours chapitre 5, slide 93 : redirection vers une autre page PHP

header("Location: Index.php");

exit;

?>