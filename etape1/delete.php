<?php
// 1. On inclut le bon fichier de config (qui est dans le dossier parent)
require_once '../config.php';

// 2. On récupère l'ID à supprimer
$id = $_GET['id'];

try {
    // 3. On établit la connexion (IMPORTANT : il faut appeler la fonction !)
    $pdo = getConnection();

    // 4. On prépare la suppression
    $sql = "DELETE FROM users WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    
    // 5. On exécute la suppression
    $stmt->execute([$id]);

} catch (PDOException $e) {
    die("Erreur lors de la suppression : " . $e->getMessage());
}

// 6. On retourne à la liste principale
header('Location: index.php');
exit();
?>
