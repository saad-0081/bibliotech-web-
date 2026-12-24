<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once '../config/db.php';
require_once '../data/fonctions.php';

$erreurs = [];
$categories = getCategories($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titre = trim(filter_var(
        $_POST['titre'] ?? '',
        FILTER_UNSAFE_RAW,
        FILTER_REQUIRE_SCALAR
    ) ?: '');

    $auteur = trim(filter_var(
        $_POST['auteur'] ?? '',
        FILTER_UNSAFE_RAW,
        FILTER_REQUIRE_SCALAR
    ) ?: '');

    $isbn = trim(filter_var(
        $_POST['isbn'] ?? '',
        FILTER_UNSAFE_RAW,
        FILTER_REQUIRE_SCALAR
    ) ?: '');

    $annee = $_POST['annee_publication'] ?? '';
    $categoriesChoisies = $_POST['categories'] ?? [];

    $nb_exemplaires = filter_var(
        $_POST['nb_exemplaires'] ?? '',
        FILTER_VALIDATE_INT,
        ['options' => [
            'min_range' => 0,
            'max_range' => 2147483647
        ]]
    );

    if ($titre === '' || strlen($titre) > 200) {
        $erreurs[] = "Titre invalide.";
    }

    if ($auteur === '' || strlen($auteur) > 150) {
        $erreurs[] = "Auteur invalide.";
    }

    if (!preg_match('/^([0-9]{9}[0-9X]|[0-9]{13})$/', $isbn)) {
        $erreurs[] = "ISBN invalide.";
    }

    if ($annee !== '') {

        $annee = filter_var(
            $annee,
            FILTER_VALIDATE_INT,
            ['options' => [
                'min_range' => 1,
                'max_range' => (int) date('Y')
            ]]
        );

        if ($annee === false) {
            $erreurs[] = "Annee de publication invalide.";
        }

    } else {
        $annee = null;
    }

    if ($nb_exemplaires === false) {
        $erreurs[] = "Nombre d'exemplaires invalide.";
    }

    if (!is_array($categoriesChoisies) || empty($categoriesChoisies)) {

        $erreurs[] = "Selectionnez au moins une categorie.";

    } else {

        $idsValides = array_map(
            'intval',
            array_column($categories, 'id_categorie')
        );

        foreach ($categoriesChoisies as $id) {

            $id = filter_var(
                $id,
                FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 1]]
            );

            if ($id === false || !in_array($id, $idsValides, true)) {
                $erreurs[] = "Categorie invalide.";
                break;
            }
        }
    }

    if (empty($erreurs)) {

    try {

        ajouterOuvrage(
            $pdo,
            $titre,
            $auteur,
            $isbn,
            $annee,
            $nb_exemplaires,
            $categoriesChoisies
        );

        $message = "Ouvrage ajoute avec succes.";

    } catch (PDOException $e) {

        if ($e->getCode() === '23505') {
            $erreurs[] = "Cet ISBN existe deja.";
        } else {
            error_log($e->getMessage());
            $erreurs[] = "Erreur lors de l'ajout de l'ouvrage.";
        }
    }
}
}

$recherche = trim(filter_var(
    $_GET['recherche'] ?? '',
    FILTER_UNSAFE_RAW,
    FILTER_REQUIRE_SCALAR
) ?: '');

$ouvrages = getOuvrages($pdo, $recherche);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des ouvrages</title>
    <link rel="stylesheet" href="/style.css?v=3">
</head>

<body class="dashboard-page">

<?php require 'header.php'; ?>

<main class="dashboard">

    <h1>Liste des ouvrages</h1>


    <form method="GET" class="search-form">

        <input type="search"
               name="recherche"
               placeholder="Rechercher par titre ou auteur"
               value="<?= htmlspecialchars($recherche) ?>">

        <button type="submit">Rechercher</button>

        <a href="ouvrages.php">Reinitialiser</a>

    </form>

    <?php if (empty($ouvrages)): ?>

        <p class="no-result">Aucun ouvrage trouve.</p>

    <?php endif; ?>


    <h2>Ajouter un ouvrage</h2>


    <?php if (!empty($erreurs)): ?>

        <div class="erreurs">

            <?php foreach ($erreurs as $erreur): ?>

                <p><?= htmlspecialchars($erreur) ?></p>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>



    <?php if (isset($message)): ?>

        <div class="success">
            <?= htmlspecialchars($message) ?>
        </div>

    <?php endif; ?>



    <form method="POST" class="ouvrage-form">

        <label for="titre">Titre *</label>

        <input type="text"
               id="titre"
               name="titre"
               maxlength="200"
               required>


        <label for="auteur">Auteur *</label>

        <input type="text"
               id="auteur"
               name="auteur"
               maxlength="150"
               required>


        <label for="isbn">ISBN *</label>

        <input type="text"
               id="isbn"
               name="isbn"
               maxlength="20"
               required>


        <label for="annee">Année de publication</label>

        <input type="number"
               id="annee"
               name="annee_publication">


        <label for="exemplaires">Nombre d'exemplaires *</label>

        <input type="number"
               id="exemplaires"
               name="nb_exemplaires"
               min="0"
               value="1"
               required>


        <label for="categories">Catégories *</label>

        <select id="categories"
                name="categories[]"
                multiple
                required>

            <?php foreach ($categories as $categorie): ?>

                <option value="<?= htmlspecialchars($categorie['id_categorie']) ?>">

                    <?= htmlspecialchars($categorie['libelle']) ?>

                </option>

            <?php endforeach; ?>

        </select>

        <small>
            Maintenez Ctrl pour selectionner plusieurs categories.
        </small>

        <br><br>

        <button type="submit">Ajouter</button>

    </form>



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