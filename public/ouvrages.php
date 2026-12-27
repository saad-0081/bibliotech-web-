<?php
require_once '../config/auth.php';

require_once '../config/db.php';
require_once '../data/fonctions.php';

$erreurs = [];
$message = $_SESSION['message'] ?? '';

if (isset($_SESSION['erreur'])) {
    $erreurs[] = $_SESSION['erreur'];
}

unset($_SESSION['message'], $_SESSION['erreur']);

$_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));

$categories = getCategories($pdo);

$post = $_SERVER['REQUEST_METHOD'] === 'POST';

$idBrut = $post
    ? ($_POST['id_modification'] ?? null)
    : ($_GET['modifier'] ?? null);

$idEdition = filter_var($idBrut, FILTER_VALIDATE_INT);

$edition = $idEdition > 0 ? getOuvrageById($pdo, $idEdition) : null;
$categoriesEdition = [];

if ($idBrut !== null && !$edition) {
    $erreurs[] = "Ouvrage introuvable.";
}

if ($edition) {
    $stmt = $pdo->prepare("SELECT id_categorie FROM ouvrage_categorie
                           WHERE id_ouvrage = ?");
    $stmt->execute([$idEdition]);
    $categoriesEdition = array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
}

if ($post) {

    $token = $_POST['csrf_token'] ?? '';

    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
        $_SESSION['erreur'] = "Formulaire invalide.";
        header('Location: ouvrages.php', true, 303);
        exit;
    }

    if (isset($_POST['supprimer'])) {
        if (!estResponsable()) retourner('ouvrages.php', 'erreurs', 'Action réservée au responsable.');

        $id = filter_var($_POST['id_ouvrage'] ?? '', FILTER_VALIDATE_INT);

        try {
            if ($id > 0 && supprimerOuvrage($pdo, $id)) {
                $_SESSION['message'] = "Ouvrage supprimé avec succès.";
            } else {
                $_SESSION['erreur'] = "Ouvrage introuvable.";
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $_SESSION['erreur'] = "Suppression impossible.";
        }

        header('Location: ouvrages.php', true, 303);
        exit;
    }

    $titre = trim((string)filter_input(INPUT_POST, 'titre'));
    $auteur = trim((string)filter_input(INPUT_POST, 'auteur'));
    $isbn = trim((string)filter_input(INPUT_POST, 'isbn'));
    $annee = $_POST['annee_publication'] ?? '';
    $nb = filter_var($_POST['nb_exemplaires'] ?? '', FILTER_VALIDATE_INT);

    $choix = filter_input(INPUT_POST, 'categories',
        FILTER_VALIDATE_INT, FILTER_REQUIRE_ARRAY);

    $annee = $annee === '' ? null : filter_var($annee, FILTER_VALIDATE_INT);

    if ($titre === '' || strlen($titre) > 200)
        $erreurs[] = "Titre invalide.";

    if ($auteur === '' || strlen($auteur) > 150)
        $erreurs[] = "Auteur invalide.";

    if (!preg_match('/^([0-9]{9}[0-9X]|[0-9]{13})$/', $isbn)
        && !($edition && $isbn === $edition['isbn']))
        $erreurs[] = "ISBN invalide.";

    if ($annee !== null && ($annee === false || $annee < 1 || $annee > date('Y')))
        $erreurs[] = "Année invalide.";

    if ($nb === false || $nb < 0 || $nb > 2147483647)
        $erreurs[] = "Nombre d'exemplaires invalide.";

    if ($edition && $nb !== false && $nb < pretsEnCours($pdo, $idEdition))
        $erreurs[] = "Moins d'exemplaires que de prêts en cours.";

    $idsValides = array_column($categories, 'id_categorie');

    if (!is_array($choix) || !$choix || array_diff($choix, $idsValides))
        $erreurs[] = "Catégories invalides.";

    if (!$erreurs) {
        try {
            if ($edition) {
                if (modifierOuvrage($pdo, $idEdition, $titre, $auteur,
                    $isbn, $annee, $nb, $choix)) {
                    $_SESSION['message'] = "Ouvrage modifié avec succès.";
                } else {
                    $_SESSION['erreur'] = "Ouvrage introuvable.";
                }
            } else {
                ajouterOuvrage($pdo, $titre, $auteur, $isbn, $annee, $nb, $choix);
                $_SESSION['message'] = "Ouvrage ajouté avec succès.";
            }

            header('Location: ouvrages.php', true, 303);
            exit;

        } catch (PDOException $e) {
            error_log($e->getMessage());
            $erreurs[] = $e->getCode() === '23505'
                ? "Cet ISBN existe déjà."
                : "Enregistrement impossible.";
        }
    }
}

$recherche = trim((string)filter_input(INPUT_GET, 'recherche'));
$ouvrages = getOuvrages($pdo, $recherche);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des ouvrages</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="dashboard-page">

<?php require 'header.php'; ?>

<main class="dashboard">

    <h1>Gestion des ouvrages</h1>
    <?php afficherFlash(); ?>

    <?php if ($message): ?>
        <div class="success"><?= h($message) ?></div>
    <?php endif; ?>

    <?php foreach ($erreurs as $erreur): ?>
        <div class="erreurs"><?= h($erreur) ?></div>
    <?php endforeach; ?>

    <form method="GET" class="search-form">
        <input type="search" name="recherche"
            placeholder="Rechercher par titre ou auteur"
            value="<?= h($recherche) ?>">

        <button>Rechercher</button>
        <a href="ouvrages.php">Réinitialiser</a>
    </form>

    <h2><?= $edition ? 'Modifier un ouvrage' : 'Ajouter un ouvrage' ?></h2>

    <form method="POST" action="ouvrages.php" class="ouvrage-form">

        <input type="hidden" name="csrf_token"
            value="<?= h($_SESSION['csrf_token']) ?>">

        <?php if ($edition): ?>
            <input type="hidden" name="id_modification"
                value="<?= h($idEdition) ?>">
        <?php endif; ?>

        <label for="titre">Titre *</label>
        <input id="titre" name="titre" maxlength="200"
            value="<?= h($edition['titre'] ?? '') ?>" required>

        <label for="auteur">Auteur *</label>
        <input id="auteur" name="auteur" maxlength="150"
            value="<?= h($edition['auteur'] ?? '') ?>" required>

        <label for="isbn">ISBN *</label>
        <input id="isbn" name="isbn" maxlength="20"
            value="<?= h($edition['isbn'] ?? '') ?>" required>

        <label for="annee">Année de publication</label>
        <input type="number" id="annee" name="annee_publication"
            value="<?= h($edition['annee_publication'] ?? '') ?>">

        <label for="nb">Nombre d'exemplaires *</label>
        <input type="number" id="nb" name="nb_exemplaires" min="0"
            value="<?= h($edition['nb_exemplaires'] ?? 1) ?>" required>

        <label for="categories">Catégories *</label>

        <select id="categories" name="categories[]" multiple required>

            <?php foreach ($categories as $c): ?>
                <option value="<?= h($c['id_categorie']) ?>"
                    <?= in_array((int)$c['id_categorie'], $categoriesEdition, true)
                        ? 'selected' : '' ?>>
                    <?= h($c['libelle']) ?>
                </option>
            <?php endforeach; ?>

        </select>

        <button><?= $edition ? 'Modifier' : 'Ajouter' ?></button>

        <?php if ($edition): ?>
            <a href="ouvrages.php">Annuler</a>
        <?php endif; ?>

    </form>

    <h2>Liste des ouvrages</h2>

    <?php if (!$ouvrages): ?>
        <p class="no-result">Aucun ouvrage trouvé.</p>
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
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($ouvrages as $o): ?>
                <tr>
                    <td><?= h($o['id_ouvrage']) ?></td>
                    <td><?= h($o['titre']) ?></td>
                    <td><?= h($o['auteur']) ?></td>
                    <td><?= h($o['isbn']) ?></td>
                    <td><?= h($o['annee_publication']) ?></td>
                    <td><?= h($o['nb_exemplaires']) ?></td>

                    <td>
                        <a class="edit-btn"
                            href="?modifier=<?= h($o['id_ouvrage']) ?>">
                            Modifier
                        </a>

                        <form method="POST" action="ouvrages.php"
                            onsubmit="return confirm('Confirmer la suppression ?')">

                            <input type="hidden" name="id_ouvrage"
                                value="<?= h($o['id_ouvrage']) ?>">

                            <input type="hidden" name="csrf_token"
                                value="<?= h($_SESSION['csrf_token']) ?>">

                            <?php if (estResponsable()): ?><button name="supprimer" class="delete-btn">
                                Supprimer
                            </button><?php endif; ?>

                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>

        </tbody>
    </table>

    <h2>Liste des catégories</h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Catégorie</th>
                <th>Description</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($categories as $c): ?>
                <tr>
                    <td><?= h($c['id_categorie']) ?></td>
                    <td><?= h($c['libelle']) ?></td>
                    <td><?= h($c['description'] ?? '') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</main>
</body>
</html>