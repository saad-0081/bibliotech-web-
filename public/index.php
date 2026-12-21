<?php
require_once '/var/www/includes/auth.php';
 require '/var/www/includes/header.php';

requireLogin();
$nom = htmlspecialchars($_SESSION['nom'], ENT_QUOTES, 'UTF-8');
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil - BiblioTech</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <h1>Bienvenue sur BiblioTech</h1>

    <p>Bonjour, <?= $nom ?> !</p>

    <nav>
        <a href="/ouvrages.php">Catalogue</a>
        <a href="/prets.php">Prêts</a>
        
<form action="/logout.php" method="POST">
    <input
        type="hidden"
        name="csrf_token"
        value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>"
    >
    <button type="submit">Déconnexion</button>
</form>

    </nav>
</body>
</html>
