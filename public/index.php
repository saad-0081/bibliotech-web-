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
    <link rel="stylesheet" href="style.css">
</head>

<body class="dashboard-page">

    <?php require 'header.php'; ?>

    <main class="dashboard">

        <h1>Bienvenue sur BiblioTech</h1>
        
        <p>Application de gestion de médiathèque.</p>

        <h2>Tableau de bord</h2>

        <div class="cards">

            <div class="dashboard-card">
                <h2>Ouvrages</h2>
                <p>Gérer les livres</p>
                <a href="ouvrages.php">Consulter</a>
            </div>

            <div class="dashboard-card">
                <h2>Prêts</h2>
                <p>Gérer les emprunts</p>
                <a href="pret.php">Consulter</a>
            </div>

            <div class="dashboard-card">
                <h2>Adhérents</h2>
                <p>Gérer les membres</p>
                <a href="adherents.php">Consulter</a>
            </div>

        </div>

    </main>

</body>
</html>