<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TP CRUD PHP/MySQL - Étape 3 (AJAX)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
    
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">
                
                <h1 class="mb-4">Utilisateurs en temps réel (AJAX)</h1>

                <div class="card mb-4 p-3 shadow-sm">
                    <label class="form-label fw-bold">Recherche instantanée :</label>
                    <input type="text" id="searchInput" class="form-control" placeholder="Tapez un email...">
                </div>

                <div class="card shadow-sm">
                    <div class="card-body">
                        <table class="table table-hover table-bordered mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Email</th>
                                    <th>Rôle</th>
                                    <th>Date création</th>
                                </tr>
                            </thead>
                            <tbody id="usersTableBody"></tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Fonction pour charger les utilisateurs
        function loadUsers(search = '') {
            // 1. On appelle notre fichier api.php
            fetch('api.php?search=' + search)
                .then(response => response.json()) // On convertit la réponse en JSON
                .then(data => {
                    const tbody = document.getElementById('usersTableBody');
                    tbody.innerHTML = ''; // On vide le tableau avant de le remplir

                    // 2. Si on a des données, on crée les lignes du tableau
                    if (data.length > 0) {
                        data.forEach(user => {
                            // On construit le HTML pour chaque ligne
                            const row = `
                                <tr>
                                    <td>${user.id}</td>
                                    <td>${user.email}</td>
                                    <td>
                                        <span class="badge bg-${user.role === 'admin' ? 'danger' : 'primary'}">
                                            ${user.role}
                                        </span>
                                    </td>
                                    <td>${user.created_at}</td>
                                </tr>
                            `;
                            tbody.innerHTML += row; // On ajoute la ligne au tableau
                        });
                    } else {
                        tbody.innerHTML = '<tr><td colspan="4" class="text-center">Aucun utilisateur trouvé</td></tr>';
                    }
                })
                .catch(error => console.error('Erreur:', error));
        }

        // 3. Événement : Quand on tape dans la barre de recherche
        document.getElementById('searchInput').addEventListener('input', (e) => {
            loadUsers(e.target.value); // On recharge avec la nouvelle recherche
        });

        // 4. Chargement initial au démarrage de la page
        loadUsers();
    </script>
    
</body>
</html>
