<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once '../config/db.php';
require_once '../data/fonctions.php';

$_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));

$erreur = $_SESSION['erreur_pret'] ?? '';
$message = $_SESSION['message_pret'] ?? '';

unset($_SESSION['erreur_pret'], $_SESSION['message_pret']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
        $erreur = "Formulaire invalide.";

    } elseif (isset($_POST['retour'])) {

        $id = filter_input(INPUT_POST, 'id_pret', FILTER_VALIDATE_INT);

        try {
            if ($id > 0 && marquerRetour($pdo, $id)) {
                $_SESSION['message_pret'] = "Retour enregistre avec succes.";
            } else {
                $_SESSION['erreur_pret'] = "Retour impossible.";
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $_SESSION['erreur_pret'] = "Erreur lors du retour.";
        }

        header('Location: pret.php', true, 303);
        exit;

    } else {

        $adherent = filter_input(INPUT_POST, 'id_adherent', FILTER_VALIDATE_INT);
        $ouvrage = filter_input(INPUT_POST, 'id_ouvrage', FILTER_VALIDATE_INT);
        $sortie = (string) filter_input(INPUT_POST, 'date_sortie');

        $date = preg_match('/^\d{4}-\d{2}-\d{2}$/D', $sortie)
            ? DateTimeImmutable::createFromFormat('!Y-m-d', $sortie)
            : false;

        $retour = ($date && $date->format('Y-m-d') === $sortie)
            ? $date->modify('+14 days')->format('Y-m-d')
            : null;

        if ($adherent <= 0 || $ouvrage <= 0 || !$retour) {
            $erreur = "Informations du pret invalides.";
        } else {
            try {
                ajouterPret($pdo, $adherent, $ouvrage, $sortie, $retour);

                $_SESSION['message_pret'] = "Pret enregistre avec succes.";
                header('Location: pret.php', true, 303);
                exit;

            } catch (PDOException $e) {
                error_log($e->getMessage());
                $erreur = "Impossible d'enregistrer le pret.";
            }
        }
    }
}

$adherents = getAdherents($pdo);
$ouvrages = getOuvrages($pdo);

$historique = isset($_GET['historique']);
$prets = getPrets($pdo, !$historique);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des prets</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="dashboard-page">

<?php require 'header.php'; ?>

<main class="dashboard">

    <h1>Gestion des prets</h1>

    <?php if ($message): ?>
        <div class="success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <?php if ($erreur): ?>
        <div class="erreurs"><?= htmlspecialchars($erreur) ?></div>
    <?php endif; ?>

    <h2>Enregistrer un pret</h2>

    <form method="POST" action="pret.php" class="ouvrage-form">

        <input type="hidden" name="csrf_token"
            value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

        <label for="adherent">Adherent </label>

        <select id="adherent" name="id_adherent" required>
            <option value="">Choisir un adherent</option>

            <?php foreach ($adherents as $a): ?>
                <option value="<?= htmlspecialchars($a['id_adherent']) ?>">
                    <?= htmlspecialchars($a['nom'].' '.$a['prenom']) ?>
                </option>
            <?php endforeach; ?>

        </select>

        <label for="ouvrage">Ouvrage </label>

        <select id="ouvrage" name="id_ouvrage" required>
            <option value="">Choisir un ouvrage</option>

            <?php foreach ($ouvrages as $o): ?>
                <option value="<?= htmlspecialchars($o['id_ouvrage']) ?>">
                    <?= htmlspecialchars($o['titre']) ?>
                </option>
            <?php endforeach; ?>

        </select>

        <label for="sortie">Date de sortie </label>

        <input type="date" id="sortie" name="date_sortie"
            value="<?= date('Y-m-d') ?>" required>

        <p>Duree du pret : 14 jours.</p>

        <button type="submit">Enregistrer le pret</button>

    </form>

    <h2><?= $historique ? 'Historique des prets' : 'Prets en cours' ?></h2>

    <a href="pret.php">Prets en cours</a> |
    <a href="pret.php?historique=1">Historique</a>

    <?php if (!$prets): ?>
        <p class="no-result">Aucun pret trouve.</p>
    <?php endif; ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Adhérent</th>
            <th>Ouvrage</th>
            <th>Date de sortie</th>
            <th>Retour prévu</th>
            <th>Retour réel</th>
            <th>Action</th>
        </tr>

        <?php foreach ($prets as $p): ?>

            <tr>
                <td><?= htmlspecialchars($p['id_pret']) ?></td>
                <td><?= htmlspecialchars($p['nom'].' '.$p['prenom']) ?></td>
                <td><?= htmlspecialchars($p['titre']) ?></td>
                <td><?= htmlspecialchars($p['date_sortie']) ?></td>
                <td><?= htmlspecialchars($p['date_retour_prevue']) ?></td>
                <td><?= htmlspecialchars($p['date_retour_reelle'] ?? 'Non retourne') ?></td>

                <td>
                    <?php if (!$p['date_retour_reelle']): ?>

                        <form method="POST" action="pret.php"
                            onsubmit="return confirm('Confirmer le retour ?')">

                            <input type="hidden" name="id_pret"
                                value="<?= htmlspecialchars($p['id_pret']) ?>">

                            <input type="hidden" name="csrf_token"
                                value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                            <button type="submit" name="retour" class="return-btn">
                                Marquer le retour
                            </button>

                        </form>

                    <?php else: ?>
                        Retourne
                    <?php endif; ?>
                </td>
            </tr>

        <?php endforeach; ?>

    </table>

</main>
</body>
</html>