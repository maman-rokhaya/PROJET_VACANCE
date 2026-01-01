<?php
function est_admin(): bool {
    return isset($_SESSION['utilisateur']) && $_SESSION['utilisateur']['role'] === 'administrateur';
}

function exiger_admin() {
    if (!est_admin()) {
        http_response_code(403);
        die('Accès interdit');
    }
}