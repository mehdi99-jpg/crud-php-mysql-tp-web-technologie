<?php
require_once '../config.php';

// Vérifier si l'ID est fourni
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php?message=" . urlencode("ID utilisateur invalide.") . "&type=danger");
    exit;
}

$id = (int)$_GET['id'];

// Récupérer l'utilisateur
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        header("Location: index.php?message=" . urlencode("Utilisateur introuvable.") . "&type=danger");
        exit;
    }
} catch(PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails de l'utilisateur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>

     <div class="container mt-5">
        <div class="row">
            <div class="col-md-8 mx-auto">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h4 class="mb-0"><i class="bi bi-person-circle"></i> Détails de l'utilisateur</h4>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <strong><i class="bi bi-hash"></i> ID :</strong>
                            </div>
                            <div class="col-md-8">
                                <?= htmlspecialchars($user['id']) ?>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <strong><i class="bi bi-person"></i> Nom :</strong>
                            </div>
                            <div class="col-md-8">
                                <?= htmlspecialchars($user['name']) ?>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <strong><i class="bi bi-envelope"></i> Email :</strong>
                            </div>
                            <div class="col-md-8">
                                <a href="mailto:<?= htmlspecialchars($user['email']) ?>">
                                    <?= htmlspecialchars($user['email']) ?>
                                </a>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <strong><i class="bi bi-calendar"></i> Âge :</strong>
                            </div>
                            <div class="col-md-8">
                                <?= htmlspecialchars($user['age']) ?> ans
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <strong><i class="bi bi-clock"></i> Créé le :</strong>
                            </div>
                            <div class="col-md-8">
                                <?= date('d/m/Y à H:i:s', strtotime($user['created_at'])) ?>
                            </div>
                        </div>

                        <?php if ($user['updated_at']): ?>
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <strong><i class="bi bi-clock-history"></i> Modifié le :</strong>
                                </div>
                                <div class="col-md-8">
                                    <?= date('d/m/Y à H:i:s', strtotime($user['updated_at'])) ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <hr>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-between">
                            <a href="index.php" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Retour à la liste
                            </a>
                            <div>
                                <a href="edit.php?id=<?= $user['id'] ?>" class="btn btn-warning">
                                    <i class="bi bi-pencil"></i> Modifier
                                </a>
                                <a href="delete.php?id=<?= $user['id'] ?>" 
                                   class="btn btn-danger"
                                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?')">
                                    <i class="bi bi-trash"></i> Supprimer
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
