<?php // TP7 page 32 : formulaire d’insertion ?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Ajouter une personne</title></head>
<body><main>
  <h1>Ajouter une personne</h1>
  <!-- Envoi des champs en méthode POST -->
  <form action="addPerson.php" method="POST">
    <label for="form_nom">Nom :</label>
    <input type="text" maxlength="20" name="valNom" id="form_nom" required>
    <label for="form_prenom">Prénom :</label>
    <input type="text" maxlength="20" name="valPrenom" id="form_prenom" required>
    <label for="form_points">Points :</label>
    <input type="number" step="any" name="valPoints" id="form_points" required>
    <nav>
      <button class="btn ajouter" type="submit">Ajouter</button>
    </nav>
  </form>
</main></body>
</html>