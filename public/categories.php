<?php
require_once '../config/auth.php';
require_once '../config/db.php';
require_once '../data/fonctions.php';
if (!estResponsable()) retourner('index.php', 'erreurs', 'Page réservée au responsable.');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfOk()) retourner('categories.php', 'erreurs', 'Formulaire invalide.');
    $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
    try {
        if (isset($_POST['supprimer'])) {
            if (!estResponsable()) retourner('categories.php', 'erreurs', 'Action réservée au responsable.');
            $pdo->prepare("DELETE FROM categorie WHERE id_categorie=?")->execute([$id]);
            retourner('categories.php', 'success', 'Suppression effectuée.');
        }
        $v = [];
        foreach (['libelle', 'description'] as $c) $v[$c] = trim((string)filter_input(INPUT_POST, $c));
        if ($v['libelle'] === '') retourner('categories.php', 'erreurs', 'Champs invalides ou manquants.');
        $p = array_values($v);
        if ($id) {
            $p[] = $id;
            $sql = "UPDATE categorie SET libelle=?, description=? WHERE id_categorie=?";
        } else {
            $sql = "INSERT INTO categorie (libelle, description) VALUES (?,?)";
        }
        $pdo->prepare($sql)->execute($p);
        retourner('categories.php', 'success', 'Enregistrement effectué.');
    } catch (PDOException $e) {
        error_log($e->getMessage());
        retourner('categories.php', 'erreurs', 'Action impossible : valeur déjà utilisée, trop longue, ou fiche liée à des prêts.');
    }
}
$idEdit = filter_input(INPUT_GET, 'modifier', FILTER_VALIDATE_INT);
$edition = $idEdit ? getLigne($pdo, 'categorie', $idEdit) : null;
debutPage('Catégories');
afficherFlash();
?>
<form method="POST" action="categories.php" class="ouvrage-form">
<?= champCsrf() ?>
<input type="hidden" name="id" value="<?= h($edition['id_categorie'] ?? '') ?>">
<label for="libelle">Libellé</label><input id="libelle" type="text" name="libelle" value="<?= h($edition['libelle'] ?? '') ?>" required>
<label for="description">Description</label><input id="description" type="text" name="description" value="<?= h($edition['description'] ?? '') ?>">
<button><?= $edition ? 'Enregistrer les modifications' : 'Ajouter' ?></button>
<?php if ($edition): ?><a href="categories.php">Annuler</a><?php endif; ?>
</form>
<table>
<tr><th>Libellé</th><th>Description</th><th>Actions</th></tr>
<?php foreach (getCategories($pdo) as $x): ?>
<tr><td><?= h($x['libelle']) ?></td><td><?= h($x['description']) ?></td>
<td><a class="edit-btn" href="?modifier=<?= h($x['id_categorie']) ?>">Modifier</a>
<?php if (estResponsable()): ?>
<form method="POST" action="categories.php" onsubmit="return confirm('Confirmer la suppression ?')">
<?= champCsrf() ?><input type="hidden" name="id" value="<?= h($x['id_categorie']) ?>">
<button name="supprimer" class="delete-btn">Supprimer</button></form>
<?php endif; ?></td></tr>
<?php endforeach; ?>
</table>
</main></body></html>
