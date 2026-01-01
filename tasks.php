<?php
require_once 'db.php';
require_once 'auth.php';
require_once 'roles.php';

exiger_connexion();

// AJOUTER UNE TACHE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action']) && $_GET['action'] === 'ajouter') {
    $stmt = $pdo->prepare("INSERT INTO taches (titre, description, statut, id_utilisateur) 
                           VALUES (?, ?, 'en_attente', ?)");
    $stmt->execute([
        $_POST['titre'],
        $_POST['description'],
        $_SESSION['utilisateur']['id_utilisateur']
    ]);
    header('Location: tasks.php');
    exit;
}

// SUPPRIMER UNE TACHE 
if (isset($_GET['action']) && $_GET['action'] === 'supprimer' && isset($_GET['id_tache'])) {
    $stmt = $pdo->prepare("DELETE FROM taches WHERE id_tache = ? AND id_utilisateur = ?");
    $stmt->execute([$_GET['id_tache'], $_SESSION['utilisateur']['id_utilisateur']]);
    header('Location: tasks.php');
    exit;
}

// === MARQUER COMME TERMINEE ===
if (isset($_GET['action']) && $_GET['action'] === 'terminer' && isset($_GET['id_tache'])) {
    $stmt = $pdo->prepare("UPDATE taches SET statut='terminee' WHERE id_tache = ? AND id_utilisateur = ?");
    $stmt->execute([$_GET['id_tache'], $_SESSION['utilisateur']['id_utilisateur']]);
    header('Location: tasks.php');
    exit;
}

// === RECUPERER LES TACHES DE L’UTILISATEUR CONNECTE ===
$stmt = $pdo->prepare("SELECT * FROM taches WHERE id_utilisateur = ? ORDER BY id_tache DESC");
$stmt->execute([$_SESSION['utilisateur']['id_utilisateur']]);
$taches = $stmt->fetchAll();
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Mes tâches</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
  <div class="d-flex justify-content-between mb-3">
    <h1 class="h3">Mes tâches</h1>
    <div>
      <a href="dashboard.php" class="btn btn-secondary">Tableau de bord</a>
      <a href="logout.php" class="btn btn-danger">Déconnexion</a>
    </div>
  </div>

  <!-- Formulaire d’ajout -->
  <div class="card mb-4">
    <div class="card-header bg-success text-white">Nouvelle tâche</div>
    <div class="card-body">
      <form method="post" action="tasks.php?action=ajouter">
        <div class="mb-3">
          <label class="form-label">Titre</label>
          <input name="titre" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Description</label>
          <textarea name="description" class="form-control"></textarea>
        </div>
        <button type="submit" class="btn btn-success">Ajouter</button>
      </form>
    </div>
  </div>

  <!-- Liste des taches -->
  <div class="card">
    <div class="card-header bg-primary text-white">Liste des tâches</div>
    <div class="card-body">
      <?php if (empty($taches)): ?>
        <p class="text-muted">Aucune tâche pour l’instant.</p>
      <?php else: ?>
      <table class="table table-striped">
        <thead>
          <tr><th>ID</th><th>Titre</th><th>Statut</th><th>Actions</th></tr>
        </thead>
        <tbody>
          <?php foreach($taches as $t): ?>
          <tr>
            <td><?= $t['id_tache'] ?></td>
            <td><?= htmlspecialchars($t['titre']) ?></td>
            <td>
              <span class="badge <?= $t['statut']==='terminee'?'bg-success':'bg-warning' ?>">
                <?= $t['statut']==='terminee'?'Terminée':'En attente' ?>
              </span>
            </td>
            <td>
              <?php if ($t['statut'] !== 'terminee'): ?>
                <a href="tasks.php?action=terminer&id_tache=<?= $t['id_tache'] ?>" class="btn btn-sm btn-success">Terminer</a>
              <?php endif; ?>
              <a href="tasks.php?action=supprimer&id_tache=<?= $t['id_tache'] ?>" class="btn btn-sm btn-danger">Supprimer</a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <?php endif; ?>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>