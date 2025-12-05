<?php
require_once '../config.php';

// On indique au navigateur qu'on va lui envoyer du JSON (pas du HTML)
header('Content-Type: application/json');

try {
    $pdo = getConnection();

    // On récupère la recherche si elle existe
    $search = isset($_GET['search']) ? cleanInput($_GET['search']) : '';

    // Requête SQL
    $sql = "SELECT * FROM users WHERE email LIKE :search ORDER BY id DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['search' => "%$search%"]);
    
    $users = $stmt->fetchAll();

    // On transforme le tableau PHP en texte JSON et on l'affiche
    echo json_encode($users);

} catch (PDOException $e) {
    // En cas d'erreur, on envoie un JSON d'erreur
    echo json_encode(['error' => $e->getMessage()]);
}
?>

