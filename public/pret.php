<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once '../config/db.php';
require_once '../data/fonctions.php';

$adherents = getAdherents($pdo);
$ouvrages = getOuvrages($pdo);
$prets = getPrets($pdo);

$_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des prêts</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="dashboard-page">

<?php require 'header.php'; ?>

<main class="dashboard">

    <h1>Gestion des prêts</h1>

    <h2>Enregistrer un prêt</h2>

    <form method="POST" class="ouvrage-form">

        <input type="hidden" name="csrf_token"
            value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

        <label>Adhérent *</label>

        <select name="id_adherent" required>
            <option value="">Choisir un adhérent</option>

            <?php foreach ($adherents as $a): ?>

                <option value="<?= htmlspecialchars($a['id_adherent']) ?>">
                    <?= htmlspecialchars($a['nom'].' '.$a['prenom']) ?>
                </option>

            <?php endforeach; ?>

        </select>

        <label>Ouvrage *</label>

        <select name="id_ouvrage" required>
            <option value="">Choisir un ouvrage</option>

            <?php foreach ($ouvrages as $o): ?>

                <option value="<?= htmlspecialchars($o['id_ouvrage']) ?>">
                    <?= htmlspecialchars($o['titre']) ?>
                </option>

            <?php endforeach; ?>

        </select>

        <label>Date de sortie *</label>
        <input type="date" name="date_sortie"
               value="<?= date('Y-m-d') ?>" required>

        <label>Date de retour prévue *</label>
        <input type="date" name="date_retour_prevue" required>

        <button type="submit">Enregistrer le prêt</button>

    </form>

    <h2>Liste des prêts</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Date de sortie</th>
            <th>Retour prévu</th>
        </tr>

        <?php foreach ($prets as $p): ?>
            <tr>
                <td><?= htmlspecialchars($p['id_pret']) ?></td>
                <td><?= htmlspecialchars($p['date_sortie']) ?></td>
                <td><?= htmlspecialchars($p['date_retour_prevue']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

</main>

</body>
</html>