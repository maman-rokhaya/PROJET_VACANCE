<?php
require_once 'db.php';
require_once 'auth.php';

if (est_connecte()) { header('Location: dashboard.php'); exit; }

$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom_utilisateur = trim($_POST['nom_utilisateur'] ?? '');
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';
    if ($nom_utilisateur && $mot_de_passe) {
        if (connecter($pdo, $nom_utilisateur, $mot_de_passe)) {
            header('Location: dashboard.php'); exit;
        } else {
            $erreur = 'Identifiants invalides';
        }
    } else {
        $erreur = 'Login et mot de passe requis';
    }
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Connexion</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-4">
      <div class="card shadow">
        <div class="card-header text-center bg-primary text-white">
          <h4>Connexion</h4>
        </div>
        <div class="card-body">
          <?php if ($erreur): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div>
          <?php endif; ?>
          <form method="post">
            <div class="mb-3">
              <label class="form-label">Login</label>
              <input type="text" name="nom_utilisateur" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Mot de passe</label>
              <input type="password" name="mot_de_passe" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Se connecter</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>