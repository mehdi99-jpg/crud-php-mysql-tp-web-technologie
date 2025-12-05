<?php
require_once '../config.php';

$limit = 5; // Nombre d'utilisateurs par page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$search = isset($_GET['search']) ? cleanInput($_GET['search']) : '';
$offset = ($page - 1) * $limit;

try {
    $pdo = getConnection();
    $sqlCount = "SELECT COUNT(*) FROM users WHERE email LIKE :search";
    $stmtCount = $pdo->prepare($sqlCount);
    $stmtCount->execute(['search' => "%$search%"]);
    $total_users = $stmtCount->fetchColumn();
    
    // Calcul du nombre total de pages
    $total_pages = ceil($total_users / $limit);

    // 2. REQUÊTE POUR RÉCUPÉRER LES DONNÉES 
    $sql = "SELECT * FROM users WHERE email LIKE :search ORDER BY id DESC LIMIT :limit OFFSET :offset";
    $stmt = $pdo->prepare($sql);
    
    // Liaison des paramètres 
    $stmt->bindValue(':search', "%$search%", PDO::PARAM_STR);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    
    $users = $stmt->fetchAll();

} catch (PDOException $e) {
    $error_message = "Erreur : " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TP CRUD PHP/MySQL - Étape 2</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
    
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">
                
                <h1 class="mb-4">Gestion des utilisateurs (Avancé)</h1>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <form action="" method="GET" class="d-flex">
                        <input type="text" name="search" class="form-control me-2" placeholder="Rechercher un email..." value="<?= htmlspecialchars($search) ?>">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i></button>
                        <?php if($search): ?>
                            <a href="index.php" class="btn btn-outline-secondary ms-2" title="Réinitialiser">X</a>
                        <?php endif; ?>
                    </form>

                    <a href="../etape1/create.php" class="btn btn-success">
                        <i class="bi bi-plus-circle"></i> Ajouter
                    </a>
                </div>

                <div class="card shadow-sm">
                    <div class="card-body">
                        <table class="table table-hover table-bordered mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Email</th>
                                    <th>Rôle</th>
                                    <th>Date</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($users) > 0): ?>
                                    <?php foreach ($users as $user): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($user['id']) ?></td>
                                            <td><?= htmlspecialchars($user['email']) ?></td>
                                            <td>
                                                <span class="badge bg-<?= $user['role'] === 'admin' ? 'danger' : 'primary' ?>">
                                                    <?= htmlspecialchars($user['role']) ?>
                                                </span>
                                            </td>
                                            <td><?= date('d/m/Y', strtotime($user['created_at'])) ?></td>
                                            <td class="text-center">
                                                <a href="../etape1/view.php?id=<?= $user['id'] ?>" class="btn btn-info btn-sm text-white"><i class="bi bi-eye"></i></a>
                                                <a href="../etape1/edit.php?id=<?= $user['id'] ?>" class="btn btn-warning btn-sm text-white"><i class="bi bi-pencil"></i></a>
                                                <a href="../etape1/delete.php?id=<?= $user['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ?')"><i class="bi bi-trash"></i></a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center">Aucun résultat trouvé.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <?php if ($total_pages > 1): ?>
                <nav class="mt-4">
                    <ul class="pagination justify-content-center">
                        <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                            <a class="page-link" href="?page=<?= $page - 1 ?>&search=<?= $search ?>">Précédent</a>
                        </li>

                        <?php for($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
                                <a class="page-link" href="?page=<?= $i ?>&search=<?= $search ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>

                        <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>">
                            <a class="page-link" href="?page=<?= $page + 1 ?>&search=<?= $search ?>">Suivant</a>
                        </li>
                    </ul>
                </nav>
                <?php endif; ?>

            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
