<?php
/* Exo 15/16 : suppression d'une personne (slides 100-103) */

// 1) Récupération de l'id envoyé par formDelete.php (slide 103)
$id = $_POST['valId'] ?? '';
if (!ctype_digit((string)$id)) {
    exit('<p class="error">id invalide. <a href="formDelete.php">Retour</a></p>');
}

try {
    // 2) Connexion PDO (slides 77-80)
    $pdo = new PDO('mysql:host=localhost;port=3306;dbname=db_persons;charset=utf8mb4',
                   'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

    // 3) DELETE sur la ligne ciblée (slide 102)
    $stmt = $pdo->prepare('DELETE FROM person WHERE id = :id');
    $stmt->execute([':id' => (int)$id]);

    // 4) Redirection vers l'accueil
    header('Location: index.html');
    exit;
} catch (PDOException $e) {
    exit('Erreur BD : ' . htmlspecialchars($e->getMessage()));
}