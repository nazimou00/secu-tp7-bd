<?php

// Cours chapitre 5, slides 80-82 : connexion à la base db_persons avec PDO
// Hôte, port, base, utilisateur root et mot de passe vide (TP7 page 2)

$pdo = new PDO(
    "mysql:host=127.0.0.1;port=3306;dbname=db_persons;charset=utf8mb4",
    "phpuser",
    "php123"
);
// Slide 82 : les erreurs SQL sont signalées par des exceptions

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Cours chapitre 5, slides 83-85 : requête, exécution, parcours des résultats
// TP7 exercice 16 (pages 43-44) : liste des personnes

$personnes = $pdo->query("SELECT * FROM person ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Gestion des personnes</title><link rel="stylesheet" href="style.css"></head>
<body><main>
  <h1>Gestion des personnes</h1>
  <table>
    <tr><th>N°</th><th>Nom</th><th>Prénom</th><th>Points</th></tr>
    <!-- Une ligne par personne ; htmlspecialchars protège l'affichage -->
    <?php foreach ($personnes as $p): ?>
    <tr>
      <td><?= $p["id"] ?></td>
      <td><?= htmlspecialchars($p["nom"]) ?></td>
      <td><?= htmlspecialchars($p["prenom"]) ?></td>
      <td><?= $p["points"] ?></td>
    </tr>
    <?php endforeach; ?>
  </table>
  <!-- Nombre de lignes et somme des points -->
  <p class="resume">
    <span><?= count($personnes) ?> ligne(s)</span>
    <span>Total point(s)= <?= array_sum(array_column($personnes, "points")) ?></span>
  </p>
  <nav>
    <a class="btn console" href="dataJson.php">Console Tableau</a>
    <a class="btn supprimer" href="formDelete.php">Supprimer</a>
    <a class="btn modifier" href="formUpdate.php">Modifier</a>
    <a class="btn ajouter" href="formAdd.php">Ajouter</a>
  </nav>
</main></body>
</html>