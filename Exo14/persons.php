<?php
$server= "localhost" ;
$utilisateur = "root";
$mot_de_passe = "";
$base = "db_persons";


$conn = new mysqli( 
    $server,
    $utilisateur ,
    $mot_de_passe,
    $base
     );
   
    // verefication de la connection 
if ($conn->connect_error) {
    echo("Erreur de connection : " .$conn->connect_error);
    exit();
}

// 2) Exécution de la requête (lecture de la table person)
$result = $conn->query("SELECT id, nom, prenom, points FROM person ORDER BY id");
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Persons</title></head>
<body>
  <h1>Result:</h1>
  <table border="1">
    <?php // 3) Parcours des lignes pour les afficher ?>
    <?php while ($r = $result->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($r['id']) ?></td>
        <td><?= htmlspecialchars($r['nom']) ?></td>
        <td><?= htmlspecialchars($r['prenom']) ?></td>
        <td><?= htmlspecialchars($r['points']) ?></td>
      </tr>
    <?php endwhile; ?>
  </table>
</body>
</html>








?>