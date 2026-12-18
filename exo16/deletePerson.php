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

// TP7 exercice 15 : récupération de l'id envoyé en POST

$id = $_POST["valId"];

// Cours chapitre 5, slides 100-103
// DELETE supprime la ligne qui a cet id

$sql = "DELETE FROM person WHERE id = :id";

// Préparation de la requête

$stmt = $pdo->prepare($sql);

// Exécution avec la valeur récupérée

$stmt->execute([":id" => $id]);

// Cours chapitre 5, slide 93 : redirection vers une autre page PHP

header("Location: Index.php");

exit;

?>