<?php
require_once '../config.php';

// Initialisation des variables pour le formulaire (éviter les erreurs "undefined")
$email = '';
$role = 'guest';
$error = '';

// Vérifie si le formulaire a été soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Récupération et nettoyage des données
    $email = cleanInput($_POST['email']);
    $password = $_POST['password']; // Le mot de passe sera hashé, pas besoin de cleanInput ici
    $role = cleanInput($_POST['role']);

    // 2. Validation simple
    if (empty($email) || empty($password)) {
        $error = "Tous les champs sont obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format d'email invalide.";
    } else {
        try {
            $pdo = getConnection();

            // 3. Vérifier si l'email existe déjà
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->rowCount() > 0) {
                $error = "Cet email est déjà utilisé.";
            } else {
                // 4. Hasher le mot de passe (Sécurité)
                $hashed_password = hashPassword($password);

                // 5. Insertion dans la base
                $sql = "INSERT INTO users (email, password, role) VALUES (?, ?, ?)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$email, $hashed_password, $role]);

                // 6. Redirection vers la liste après succès
                header("Location: index.php");
                exit();
            }
        } catch (PDOException $e) {
            $error = "Erreur BDD : " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un utilisateur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h3 class="mb-0">Nouvel Utilisateur</h3>
                </div>
                <div class="card-body">
                    
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>

                    <form action="" method="POST">
                        <div class="mb-3">
                            <label for="email" class="form-label">Adresse Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?= $email ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Mot de passe</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>

                        <div class="mb-3">
                            <label for="role" class="form-label">Rôle</label>
                            <select class="form-select" id="role" name="role">
                                <option value="guest" <?= $role == 'guest' ? 'selected' : '' ?>>Invité (Guest)</option>
                                <option value="editor" <?= $role == 'editor' ? 'selected' : '' ?>>Éditeur</option>
                                <option value="author" <?= $role == 'author' ? 'selected' : '' ?>>Auteur</option>
                                <option value="admin" <?= $role == 'admin' ? 'selected' : '' ?>>Administrateur</option>
                            </select>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success">Créer l'utilisateur</button>
                            <a href="index.php" class="btn btn-secondary">Annuler</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>