
<?php
require_once '/var/www/includes/auth.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Méthode non autorisée.');
}

if (!verifyCsrfToken()) {
    http_response_code(403);
    exit('Token CSRF invalide.');
}

$_SESSION = [];

session_destroy();

header('Location: /login.php');
exit;
