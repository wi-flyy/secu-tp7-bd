<?php
/* Exo 14/16 : mise à jour d'une personne (slides 95-99) */

// 1) Récupération des données du formulaire formUpdate.php (slide 98)
$id     = $_POST['valId'] ?? '';
$nom    = trim($_POST['valNom'] ?? '');
$prenom = trim($_POST['valPrenom'] ?? '');
$points = $_POST['valPoints'] ?? '';

if (!ctype_digit((string)$id) || $nom === '' || $prenom === '' || !is_numeric($points)) {
    exit('<p class="error">Données invalides. <a href="formUpdate.php">Retour</a></p>');
}

try {
    // 2) Connexion PDO (slides 77-80)
    $pdo = new PDO('mysql:host=localhost;port=3306;dbname=db_persons;charset=utf8mb4',
                   'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

    // 3) UPDATE ciblé par la clé primaire (slide 99)
    $stmt = $pdo->prepare('UPDATE person SET nom = :nom, prenom = :prenom, points = :points WHERE id = :id');
    $stmt->execute([':nom' => $nom, ':prenom' => $prenom, ':points' => (float)$points, ':id' => (int)$id]);

    // 4) Redirection vers l'accueil
    header('Location: index.html');
    exit;
} catch (PDOException $e) {
    exit('Erreur BD : ' . htmlspecialchars($e->getMessage()));
}