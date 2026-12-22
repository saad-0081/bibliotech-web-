<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil - BiblioTech</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php require 'header.php'; ?>

    <h1>Bienvenue sur BiblioTech</h1>
    <h2>Tableau de bord</h2>
    <p>Application de gestion de médiathèque.</p>

</body>
</html>