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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - BiblioTech</title>
    <link rel="stylesheet" href="/style.css?v=2">
</head>

<body cleass="dashboard-page">

    <?php require 'header.php'; ?>

    <main class="dashboard">

        <h1>Bienvenue sur BiblioTech</h1>
        
        <p>Application de gestion de mediatheque.</p>

        <h2>Tableau de bord</h2>

        <div class="cards">

            <div class="dashboard-card">
                <h2>Ouvrages</h2>
                <p>Gerer les livres</p>
                <a href="ouvrages.php">Consulter</a>
            </div>

            <div class="dashboard-card">
                <h2>Pret</h2>
                <p>Gerer les emprunts</p>
                <a href="pret.php">Consulter</a>
            </div>

            <div class="dashboard-card">
                <h2>Adherents</h2>
                <p>Gerer les membres</p>
                <a href="adherents.php">Consulter</a>
            </div>

        </div>

    </main>

</body>
</html>