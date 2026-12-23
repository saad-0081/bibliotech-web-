<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once '../config/db.php';
require_once '../data/fonctions.php';

$recherche = trim($_GET['recherche'] ?? '');
$ouvrages = getOuvrages($pdo, $recherche);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des ouvrages</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="dashboard-page">

<?php require 'header.php'; ?>

<main class="dashboard">

    <h1>Liste des ouvrages</h1>
          <form method="GET" class="search-form">
    <input type="search" name="recherche"
           placeholder="Rechercher par titre ou auteur"
           value="<?= htmlspecialchars($recherche) ?>">

    <button type="submit">Rechercher</button>
       <a href="ouvrages.php">Réinitialiser</a>
         </form> 
         <?php if (empty($ouvrages)): ?>
    <p class="no-result">pas trouve.</p>
     <?php endif; ?>      
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Titre</th>
                <th>Auteur</th>
                <th>ISBN</th>
                <th>Année</th>
                <th>Exemplaires</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($ouvrages as $ouvrage): ?>
                <tr>
                    <td><?= htmlspecialchars($ouvrage['id_ouvrage']) ?></td>
                    <td><?= htmlspecialchars($ouvrage['titre']) ?></td>
                    <td><?= htmlspecialchars($ouvrage['auteur']) ?></td>
                    <td><?= htmlspecialchars($ouvrage['isbn']) ?></td>
                    <td><?= htmlspecialchars($ouvrage['annee_publication'] ?? '') ?></td>
                    <td><?= htmlspecialchars($ouvrage['nb_exemplaires']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</main>
</body>
</html>