<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));

function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function estResponsable() { return ($_SESSION['role'] ?? '') === 'responsable'; }
function csrfOk() {
    $t = $_POST['csrf_token'] ?? '';
    return is_string($t) && hash_equals($_SESSION['csrf_token'], $t);
}
function champCsrf() {
    return '<input type="hidden" name="csrf_token" value="' . h($_SESSION['csrf_token']) . '">';
}
function retourner($page, $type, $texte) {
    $_SESSION['flash'] = [$type, $texte];
    header("Location: $page", true, 303);
    exit;
}
function afficherFlash() {
    if (isset($_SESSION['flash'])) {
        [$type, $texte] = $_SESSION['flash'];
        echo '<div class="' . h($type) . '">' . h($texte) . '</div>';
        unset($_SESSION['flash']);
    }
}
function debutPage($titre) { ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($titre) ?> - BiblioTech</title>
    <link rel="stylesheet" href="/style.css?v=3">
</head>
<body class="dashboard-page">
<?php require '/var/www/html/header.php'; ?>
<main class="dashboard">
    <h1><?= h($titre) ?></h1>
<?php }
