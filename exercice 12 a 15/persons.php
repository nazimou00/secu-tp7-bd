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

// Cours chapitre 5, slides 83-85 : requête, exécution, parcours des résultats
// TP7 exercice 12 (page 30) : sélection de toutes les personnes

$stmt = $pdo->query("SELECT * FROM person ORDER BY id");

?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Personnes</title></head>
<body>
  <h1>Result:</h1>
  <table border="1">
    <!-- Lecture ligne par ligne du résultat -->
    <?php while ($p = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
    <tr>
      <td><?= $p["id"] ?></td>
      <td><?= htmlspecialchars($p["nom"]) ?></td>
      <td><?= htmlspecialchars($p["prenom"]) ?></td>
      <td><?= $p["points"] ?></td>
    </tr>
    <?php endwhile; ?>
  </table>
</body>
</html>