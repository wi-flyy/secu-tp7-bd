<?php /* Exo 13 : formulaire d'insertion (vu dans les  slides 90-91) */ ?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8">
<title>Ajouter</title>
<link rel="stylesheet" href="style.css">
</head>

<body>
  <!-- Les données partent en POST vers addPerson.php (slide 90) -->
  <form action="addPerson.php" method="POST">
     <p><label for="form_nom">Nom:</label> <input type="text" name="valNom" id="form_nom" required></p>
     <p><label for="form_prenom">Prénom:</label> <input type="text" name="valPrenom" id="form_prenom" required></p>
     <p><label for="form_points">Points:</label> <input type="number" step="any" name="valPoints" id="form_points" required></p>
     <p><button class="btn add" type="submit">Insérer</button>
     <a class="btn cancel" href="index.html">Annuler</a></p>
  </form>
</body>
</html>