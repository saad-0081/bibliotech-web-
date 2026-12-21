<?php
require_once '/var/www/includes/auth.php';
requireLogin();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BiblioTech - Prêts</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>

    <?php require '/var/www/includes/header.php'; ?>

    <main>
        <h1>Gestion des prêts</h1>

        <p>
            Bienvenue dans la gestion des prêts BiblioTech.
        </p>

        <section class="card">
            <h2>Liste des prêts</h2>
            <p>
                Les prêts enregistrés seront affichés ici.
            </p>
        </section>
    </main>

</body>
</html>
