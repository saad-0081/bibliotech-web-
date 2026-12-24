<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once '../config/db.php';
require_once '../data/fonctions.php';

$adherents = getAdherents($pdo);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des adhérents</title>
    <link rel="stylesheet" href="/style.css?v=2">
</head>

<body class="dashboard-page">

<?php require_once 'header.php'; ?>

<main class="dashboard">
    <h1>Liste des adhérents</h1>

    <?php foreach ($adherents as $adherent): ?>
        <p><?= htmlspecialchars($adherent['nom']) ?></p>
    <?php endforeach; ?>

</main>

</body>
</html>