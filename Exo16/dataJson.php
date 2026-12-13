<?php
/* Exo 16 : lecture de la table person et export en JSON (slides 79-88) */
try {
    // 1) Connexion PDO (slides 77-80)
    $pdo = new PDO('mysql:host=localhost;port=3306;dbname=db_persons;charset=utf8mb4',
                   'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

    // 2) Exécution de la requête ; résultats dans un tableau associatif (slide 84)
    $rows = $pdo->query('SELECT id, nom, prenom, points FROM person ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);

    // 3) Typage : MySQL renvoie des chaînes, on remet des nombres pour le JSON
    foreach ($rows as &$r) { $r['id'] = (int)$r['id']; $r['points'] = (float)$r['points']; }
    unset($r);
    $json = json_encode($rows, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
} catch (PDOException $e) {
    http_response_code(500);
    exit(json_encode(['erreur' => $e->getMessage()]));
}

// 4a) Mode "Console" (bouton de index.html) : page HTML avec lien Retour
if (isset($_GET['view'])) { ?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Console</title><link rel="stylesheet" href="style.css"></head>
<body>
  <pre><?= htmlspecialchars($json) ?></pre>
  <p><a class="btn cancel" href="index.html">Retour</a></p>
  <script>
    // Affiche aussi le tableau dans la console du navigateur (F12)
    console.table(<?= $json ?>);
  </script>
</body>
</html>
<?php
    exit;
}

// 4b) Mode par défaut : JSON pur, consommé par index.html via fetch
header('Content-Type: application/json; charset=utf-8');
echo $json;