<?php
/* Exo 15 : formulaire de suppression (voir slides 101-103) */
$id = isset($_GET['id']) ? htmlspecialchars($_GET['id']) : '';
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Supprimer</title><link rel="stylesheet" href="style.css"></head>
<body>
  <!-- Envoi en POST vers deletePerson.php (slide 103) -->
  <form action="deletePerson.php" method="POST">
    <p><label for="form_id">id:</label> <input type="number" name="valId" id="form_id" value="<?= $id ?>" required></p>
    <p><button class="btn delete" type="submit">Supprimer</button>
       <a class="btn cancel" href="index.html">Annuler</a></p>
  </form>
</body>
</html>