<?php
/* Exo 14 : formulaire de mise à jour (voir slides 96-98) */
// L'id peut être pré-rempli depuis index.html (?id=...) ; on l'échappe contre le XSS
$id = isset($_GET['id']) ? htmlspecialchars($_GET['id']) : '';
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Modifier</title><link rel="stylesheet" href="style.css"></head>
<body>
  <!-- Envoi en POST vers updatePerson.php (slide 98) -->
  <form action="updatePerson.php" method="POST">
    <p><label for="form_id">id:</label> <input type="number" name="valId" id="form_id" value="<?= $id ?>" required></p>
    <p><label for="form_nom">Nom:</label> <input type="text" name="valNom" id="form_nom" required></p>
    <p><label for="form_prenom">Prénom:</label> <input type="text" name="valPrenom" id="form_prenom" required></p>
    <p><label for="form_points">Points:</label> <input type="number" step="any" name="valPoints" id="form_points" required></p>
    <p><button class="btn update" type="submit">Edit</button>
       <a class="btn cancel" href="index.html">Annuler</a></p>
  </form>
</body>
</html>