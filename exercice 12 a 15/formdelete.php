<?php // TP7 page 40 : formulaire de suppression ?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Supprimer une personne</title></head>
<body><main>
  <h1>Supprimer une personne</h1>
  <!-- Envoi des champs en méthode POST -->
  <form action="deletePerson.php" method="POST">
    <label for="form_id">id :</label>
    <input type="number" min="1" name="valId" id="form_id" required>
    <nav>
      <button class="btn supprimer" type="submit">Supprimer</button>
    </nav>
  </form>
</main></body>
</html>