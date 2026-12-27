<?php
require_once '../config/auth.php';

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

    } elseif (isset($_POST['supprimer'])) {
        if (!estResponsable()) retourner('pret.php', 'erreurs', 'Action réservée au responsable.');
        $pdo->prepare("DELETE FROM pret WHERE id_pret=?")->execute([filter_input(INPUT_POST, 'id_pret', FILTER_VALIDATE_INT)]);
        retourner('pret.php', 'success', 'Prêt supprimé.');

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

        if ($adherent <= 0 || $ouvrage <= 0 || !$retour || $sortie > date('Y-m-d')) {
            $erreur = "Informations du pret invalides.";
        } else {
            try {
                $id = filter_input(INPUT_POST, 'id_modification', FILTER_VALIDATE_INT) ?: null;
                if (enregistrerPret($pdo, $adherent, $ouvrage, $sortie, $retour, $id)) {
                    retourner('pret.php', 'success', 'Prêt enregistré.');
                }
                $erreur = "Prêt impossible : aucun exemplaire disponible ou adhérent suspendu.";

            } catch (PDOException $e) {
                error_log($e->getMessage());
                $erreur = "Impossible d'enregistrer le pret.";
            }
        }
    }
}

$idEdit = filter_input(INPUT_GET, 'modifier', FILTER_VALIDATE_INT);
$edition = $idEdit ? getLigne($pdo, 'pret', $idEdit) : null;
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

    <?php afficherFlash(); ?>
    <h2><?= $edition ? 'Modifier le prêt' : 'Enregistrer un prêt' ?></h2>

    <form method="POST" action="pret.php" class="ouvrage-form">

        <input type="hidden" name="csrf_token"
            value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

        <input type="hidden" name="id_modification" value="<?= h($edition['id_pret'] ?? '') ?>">

        <label for="adherent">Adherent </label>

        <select id="adherent" name="id_adherent" required>
            <option value="">Choisir un adherent</option>

            <?php foreach ($adherents as $a): ?>
                <option value="<?= h($a['id_adherent']) ?>" <?= ($edition['id_adherent'] ?? null) == $a['id_adherent'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($a['nom'].' '.$a['prenom']) ?>
                </option>
            <?php endforeach; ?>

        </select>

        <label for="ouvrage">Ouvrage </label>

        <select id="ouvrage" name="id_ouvrage" required>
            <option value="">Choisir un ouvrage</option>

            <?php foreach ($ouvrages as $o): ?>
                <option value="<?= h($o['id_ouvrage']) ?>" <?= ($edition['id_ouvrage'] ?? null) == $o['id_ouvrage'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($o['titre']) ?>
                </option>
            <?php endforeach; ?>

        </select>

        <label for="sortie">Date de sortie </label>

        <input type="date" id="sortie" name="date_sortie"
            value="<?= h($edition['date_sortie'] ?? date('Y-m-d')) ?>" max="<?= date('Y-m-d') ?>" required>

        <p>Duree du pret : 14 jours.</p>

        <button type="submit">Enregistrer le prêt</button>
        <?php if ($edition): ?><a href="pret.php">Annuler</a><?php endif; ?>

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
                    <a class="edit-btn" href="?modifier=<?= h($p['id_pret']) ?>">Modifier</a>
                    <?php if (estResponsable()): ?>
                        <form method="POST" action="pret.php" onsubmit="return confirm('Supprimer ce prêt ?')">
                            <?= champCsrf() ?><input type="hidden" name="id_pret" value="<?= h($p['id_pret']) ?>">
                            <button name="supprimer" class="delete-btn">Supprimer</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>

        <?php endforeach; ?>

    </table>

</main>
</body>
</html>