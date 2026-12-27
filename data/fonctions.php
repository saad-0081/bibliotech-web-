<?php
function getOuvrages($pdo, $recherche = '') {
    $stmt = $pdo->prepare("SELECT * FROM ouvrage WHERE titre ILIKE ? OR auteur ILIKE ?");
    $stmt->execute(["%$recherche%", "%$recherche%"]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function getPrets($pdo, $enCours = false) {
    $sql = "SELECT p.*, a.nom, a.prenom, o.titre FROM pret p
        INNER JOIN adherent a ON p.id_adherent = a.id_adherent
        INNER JOIN ouvrage o ON p.id_ouvrage = o.id_ouvrage";
    if ($enCours) $sql .= " WHERE p.date_retour_reelle IS NULL";
    $stmt = $pdo->prepare($sql . " ORDER BY p.id_pret DESC");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function getAdherents($pdo) {
    $stmt = $pdo->prepare("SELECT * FROM adherent");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function getCategories($pdo) {
    $stmt = $pdo->prepare("SELECT * FROM categorie ORDER BY libelle");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function getOuvrageById($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM ouvrage WHERE id_ouvrage=?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
function lierCategories($pdo, $id, $categories) {
    $stmt = $pdo->prepare("INSERT INTO ouvrage_categorie (id_ouvrage, id_categorie) VALUES (?,?)");
    foreach (array_unique($categories) as $c) $stmt->execute([$id, $c]);
}

function ajouterOuvrage($pdo, $titre, $auteur, $isbn, $annee, $nb, $categories) {
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("INSERT INTO ouvrage (titre, auteur, isbn, annee_publication, nb_exemplaires)
            VALUES (?,?,?,?,?) RETURNING id_ouvrage");
        $stmt->execute([$titre, $auteur, $isbn, $annee, $nb]);
        lierCategories($pdo, $stmt->fetchColumn(), $categories);
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        throw $e;
    }
}

function modifierOuvrage($pdo, $id, $titre, $auteur, $isbn, $annee, $nb, $categories) {
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("UPDATE ouvrage SET titre=?, auteur=?, isbn=?,
            annee_publication=?, nb_exemplaires=? WHERE id_ouvrage=?");
        $stmt->execute([$titre, $auteur, $isbn, $annee, $nb, $id]);
        if (!$stmt->rowCount()) {
            $pdo->rollBack();
            return false;
        }
        $pdo->prepare("DELETE FROM ouvrage_categorie WHERE id_ouvrage=?")->execute([$id]);
        lierCategories($pdo, $id, $categories);
        $pdo->commit();
        return true;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        throw $e;
    }
}
function supprimerOuvrage($pdo, $id) {
    $stmt = $pdo->prepare("DELETE FROM ouvrage WHERE id_ouvrage=?");
    $stmt->execute([$id]);
    return $stmt->rowCount() > 0;
}
function ajouterPret($pdo, $adherent, $ouvrage, $sortie, $retour) {
    $stmt = $pdo->prepare("INSERT INTO pret (id_adherent, id_ouvrage, date_sortie, date_retour_prevue) VALUES (?,?,?,?)");
    return $stmt->execute([$adherent, $ouvrage, $sortie, $retour]);
}
function marquerRetour($pdo, $id) {
    $stmt = $pdo->prepare("UPDATE pret SET date_retour_reelle=CURRENT_DATE
        WHERE id_pret=? AND date_retour_reelle IS NULL AND date_sortie <= CURRENT_DATE");
    $stmt->execute([$id]);
    return $stmt->rowCount() > 0;
}
