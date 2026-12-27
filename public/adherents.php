<?php
require_once '../config/auth.php';
require_once '../config/db.php';
require_once '../data/fonctions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfOk()) retourner('adherents.php', 'erreurs', 'Formulaire invalide.');
    $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
    try {
        if (isset($_POST['supprimer'])) {
            if (!estResponsable()) retourner('adherents.php', 'erreurs', 'Action réservée au responsable.');
            $pdo->prepare("DELETE FROM adherent WHERE id_adherent=?")->execute([$id]);
            retourner('adherents.php', 'success', 'Suppression effectuée.');
        }
        $v = [];
        foreach (['nom', 'prenom', 'email', 'telephone', 'statut'] as $c) $v[$c] = trim((string)filter_input(INPUT_POST, $c));
        if ($v['nom'] === '' || $v['prenom'] === '' || $v['email'] === '' || $v['statut'] === '' || !filter_var($v['email'], FILTER_VALIDATE_EMAIL) || !in_array($v['statut'], ['actif','suspendu'], true)) retourner('adherents.php', 'erreurs', 'Champs invalides ou manquants.');
        $p = array_values($v);
        if ($id) {
            $p[] = $id;
            $sql = "UPDATE adherent SET nom=?, prenom=?, email=?, telephone=?, statut=? WHERE id_adherent=?";
        } else {
            $sql = "INSERT INTO adherent (nom, prenom, email, telephone, statut) VALUES (?,?,?,?,?)";
        }
        $pdo->prepare($sql)->execute($p);
        retourner('adherents.php', 'success', 'Enregistrement effectué.');
    } catch (PDOException $e) {
        error_log($e->getMessage());
        retourner('adherents.php', 'erreurs', 'Action impossible : valeur déjà utilisée, trop longue, ou fiche liée à des prêts.');
    }
}
$idEdit = filter_input(INPUT_GET, 'modifier', FILTER_VALIDATE_INT);
$edition = $idEdit ? getLigne($pdo, 'adherent', $idEdit) : null;
debutPage('Adhérents');
afficherFlash();
?>
<form method="POST" action="adherents.php" class="ouvrage-form">
<?= champCsrf() ?>
<input type="hidden" name="id" value="<?= h($edition['id_adherent'] ?? '') ?>">
<label for="nom">Nom</label><input id="nom" type="text" name="nom" value="<?= h($edition['nom'] ?? '') ?>" required>
<label for="prenom">Prénom</label><input id="prenom" type="text" name="prenom" value="<?= h($edition['prenom'] ?? '') ?>" required>
<label for="email">E-mail</label><input id="email" type="email" name="email" value="<?= h($edition['email'] ?? '') ?>" required>
<label for="telephone">Téléphone</label><input id="telephone" type="tel" name="telephone" value="<?= h($edition['telephone'] ?? '') ?>">
<label for="statut">Statut</label><select id="statut" name="statut">
<?php foreach (['actif','suspendu'] as $s): ?><option <?= ($edition['statut'] ?? '') === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select>
<button><?= $edition ? 'Enregistrer les modifications' : 'Ajouter' ?></button>
<?php if ($edition): ?><a href="adherents.php">Annuler</a><?php endif; ?>
</form>
<table>
<tr><th>Nom</th><th>Prénom</th><th>E-mail</th><th>Téléphone</th><th>Statut</th><th>Actions</th></tr>
<?php foreach (getAdherents($pdo) as $x): ?>
<tr><td><?= h($x['nom']) ?></td><td><?= h($x['prenom']) ?></td><td><?= h($x['email']) ?></td><td><?= h($x['telephone']) ?></td><td><?= h($x['statut']) ?></td>
<td><a class="edit-btn" href="?modifier=<?= h($x['id_adherent']) ?>">Modifier</a>
<?php if (estResponsable()): ?>
<form method="POST" action="adherents.php" onsubmit="return confirm('Confirmer la suppression ?')">
<?= champCsrf() ?><input type="hidden" name="id" value="<?= h($x['id_adherent']) ?>">
<button name="supprimer" class="delete-btn">Supprimer</button></form>
<?php endif; ?></td></tr>
<?php endforeach; ?>
</table>
</main></body></html>
