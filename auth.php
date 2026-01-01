<?php
session_start();

function est_connecte(): bool {
    return isset($_SESSION['utilisateur']);
}

function exiger_connexion() {
    if (!est_connecte()) {
        header('Location: index.php');
        exit;
    }
}

function connecter(PDO $pdo, string $nom_utilisateur, string $mot_de_passe): bool {
    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE nom_utilisateur = ?");
    $stmt->execute([$nom_utilisateur]);
    $u = $stmt->fetch();
    if ($u && $u['mot_de_passe'] === sha1($mot_de_passe)) {
        $_SESSION['utilisateur'] = [
            'id_utilisateur' => $u['id_utilisateur'],
            'nom_utilisateur' => $u['nom_utilisateur'],
            'role' => $u['role']
        ];
        return true;
    }
    return false;
}

function deconnecter() {
    session_destroy();
    header('Location: index.php');
    exit;
}