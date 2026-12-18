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

// Cours chapitre 5, slides 83-85 : requête, exécution, tableau associatif
// TP7 exercice 16 : lecture de toutes les personnes

$stmt = $pdo->query("SELECT id, nom, prenom, points FROM person ORDER BY id");

$personnes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Conversion du tableau PHP en JSON

$json = json_encode($personnes, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);


?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Console Tableau</title><link rel="stylesheet" href="style.css"></head>
<body><main>
  <h1>Console Tableau</h1>
  <pre><?= htmlspecialchars($json) ?></pre>
  <nav><a class="btn console" href="Index.php">Retour</a></nav>
</main></body>
</html>