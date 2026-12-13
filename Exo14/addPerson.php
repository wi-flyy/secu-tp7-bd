<?php
/* Exo 13/16 : insertion d'une personne dans db_persons.person (slides 89-94) */

// 1) Récupération des données du formulaire formAdd.php (slide 91)
$nom    = trim($_POST['valNom'] ?? '');
$prenom = trim($_POST['valPrenom'] ?? '');
$points = $_POST['valPoints'] ?? '';

// Validation minimale côté serveur
if ($nom === '' || $prenom === '' || !is_numeric($points)) {
    exit('<p class="error">Données invalides. <a href="formAdd.php">Retour</a></p>');
}

try {
    // 2) Connexion PDO (slides 77-80) : Host localhost, port 3306, user root, mdp vide
    $pdo = new PDO('mysql:host=localhost;port=3306;dbname=db_persons;charset=utf8mb4',
                   'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

    // 3) Requête préparée (évite l'injection SQL) puis exécution (slide 92)
    $stmt = $pdo->prepare('INSERT INTO person (nom, prenom, points) VALUES (:nom, :prenom, :points)');
    $stmt->execute([':nom' => $nom, ':prenom' => $prenom, ':points' => (float)$points]);

    // 4) Redirection vers la page d'accueil (slide 93)
    header('Location: index.html');
    exit;
} catch (PDOException $e) {
    exit('Erreur BD : ' . htmlspecialchars($e->getMessage()));
}