<?php
require_once 'db.php';
require_once 'auth.php';
require_once 'roles.php';

exiger_connexion();
exiger_admin();

// Recuperer tous les utilisateurs
$stmt = $pdo->query("SELECT * FROM utilisateurs ORDER BY date_creation DESC");
$utilisateurs = $stmt->fetchAll();
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Gestion des utilisateurs</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
  <div class="d-flex justify-content-between mb-3">
    <h1 class="h3">Utilisateurs</h1>
    <div>
      <a href="dashboard.php" class="btn btn-secondary">Tableau de bord</a>
      <a href="logout.php" class="btn btn-danger">Déconnexion</a>
    </div>
  </div>

  <div class="card">
    <div class="card-header bg-primary text-white">Liste des utilisateurs</div>
    <div class="card-body">
      <table class="table table-striped">
        <thead>
          <tr><th>ID</th><th>Nom</th><th>Rôle</th><th>Date</th></tr>
        </thead>
        <tbody>
          <?php foreach($utilisateurs as $u): ?>
          <tr>
            <td><?= $u['id_utilisateur'] ?></td>
            <td><?= htmlspecialchars($u['nom_utilisateur']) ?></td>
            <td><?= $u['role'] ?></td>
            <td><?= $u['date_creation'] ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>