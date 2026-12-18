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

// TP7 exercice 14 : récupération des données POST

$id = $_POST["valId"];
$nom = $_POST["valNom"];
$prenom = $_POST["valPrenom"];
$points = $_POST["valPoints"];

// Cours chapitre 5, slides 95-99
// UPDATE permet de modifier les informations d'une ligne

$sql = "UPDATE person
        SET nom = :nom,
            prenom = :prenom,
            points = :points
        WHERE id = :id";

// Préparation de la requête

$stmt = $pdo->prepare($sql);

// Exécution avec les valeurs récupérées

$stmt->execute([
    ":nom" => $nom,
    ":prenom" => $prenom,
    ":points" => $points,
    ":id" => $id
]);

// Cours chapitre 5, slide 93 : redirection vers une autre page PHP

header("Location: Index.php");

exit;

?>