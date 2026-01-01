<?php
require_once 'db.php';
require_once 'auth.php';
require_once 'roles.php';

exiger_connexion();

$stats = null;
if (est_admin()) {
    $stats = [
        'utilisateurs' => (int)$pdo->query("SELECT COUNT(*) c FROM utilisateurs")->fetch()['c'],
        'taches'       => (int)$pdo->query("SELECT COUNT(*) c FROM taches")->fetch()['c'],
        'terminees'    => (int)$pdo->query("SELECT COUNT(*) c FROM taches WHERE statut='terminee'")->fetch()['c']
    ];
    $stats['en_attente'] = $stats['taches'] - $stats['terminees'];
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Tableau de bord</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Tableau de bord</h1>
    <div>
      <a href="tasks.php" class="btn btn-primary">Mes tâches</a>
      <?php if (est_admin()): ?>
        <a href="users.php" class="btn btn-warning">Utilisateurs</a>
      <?php endif; ?>
      <a href="logout.php" class="btn btn-danger">Déconnexion</a>
    </div>
  </div>

  <div class="card">
    <div class="card-body">
      <p><strong>Connecté :</strong> <?= htmlspecialchars($_SESSION['utilisateur']['nom_utilisateur']) ?></p>
      <p><strong>Rôle :</strong> <?= htmlspecialchars($_SESSION['utilisateur']['role']) ?></p>
    </div>
  </div>

  <?php if ($stats): ?>
  <div class="row mt-4">
    <div class="col-md-3">
      <div class="card text-center">
        <div class="card-body">
          <h5 class="card-title">Utilisateurs</h5>
          <p class="display-6"><?= $stats['utilisateurs'] ?></p>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-center">
        <div class="card-body">
          <h5 class="card-title">Tâches</h5>
          <p class="display-6"><?= $stats['taches'] ?></p>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-center">
        <div class="card-body">
          <h5 class="card-title">Terminées</h5>
          <p class="display-6 text-success"><?= $stats['terminees'] ?></p>
          </div>
      </div>
    </div>
  </div>
<?php endif; ?>
