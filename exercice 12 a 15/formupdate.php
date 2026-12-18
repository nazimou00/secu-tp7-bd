<?php // TP7 page 36 : formulaire de mise à jour ?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Modifier une personne</title></head>
<body><main>
  <h1>Modifier une personne</h1>
  <!-- Envoi des champs en méthode POST -->
  <form action="updatePerson.php" method="POST">
    <label for="form_id">id :</label>
    <input type="number" min="1" name="valId" id="form_id" required>
    <label for="form_nom">Nom :</label>
    <input type="text" maxlength="20" name="valNom" id="form_nom" required>
    <label for="form_prenom">Prénom :</label>
    <input type="text" maxlength="20" name="valPrenom" id="form_prenom" required>
    <label for="form_points">Points :</label>
    <input type="number" step="any" name="valPoints" id="form_points" required>
    <nav>
      <button class="btn modifier" type="submit">Modifier</button>
    </nav>
  </form>
</main></body>
</html>