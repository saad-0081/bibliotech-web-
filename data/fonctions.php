<?php

function getOuvrages($pdo, $recherche = '') {
    $stmt = $pdo->prepare("SELECT * FROM ouvrage
        WHERE titre ILIKE :titre OR auteur ILIKE :auteur");

    $stmt->execute([
        'titre' => "%$recherche%",
        'auteur' => "%$recherche%"
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getPrets($pdo) {
    return $pdo->query("SELECT * FROM pret")->fetchAll();
}

function getAdherents($pdo) {
    return $pdo->query("SELECT * FROM adherent")->fetchAll();
}

function getCategories($pdo) {
    $stmt = $pdo->prepare("SELECT * FROM categorie ORDER BY libelle");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function ajouterOuvrage($pdo, $titre, $auteur, $isbn,
                        $annee, $nb_exemplaires, $categories) {

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("
            INSERT INTO ouvrage
            (titre, auteur, isbn, annee_publication, nb_exemplaires)
            VALUES
            (:titre, :auteur, :isbn, :annee, :exemplaires)
            RETURNING id_ouvrage
        ");

        $stmt->execute([
            'titre' => $titre,
            'auteur' => $auteur,
            'isbn' => $isbn,
            'annee' => $annee,
            'exemplaires' => $nb_exemplaires
        ]);

        $id_ouvrage = $stmt->fetchColumn();

        $stmt = $pdo->prepare("
            INSERT INTO ouvrage_categorie
            (id_ouvrage, id_categorie)
            VALUES (:ouvrage, :categorie)
        ");

        foreach (array_unique($categories) as $id_categorie) {
            $stmt->execute([
                'ouvrage' => $id_ouvrage,
                'categorie' => $id_categorie
            ]);
        }

        $pdo->commit();

    } catch (PDOException $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        throw $e;
    }
}
function supprimerOuvrage($pdo, $id) {
    $stmt = $pdo->prepare("DELETE FROM ouvrage WHERE id_ouvrage = ?");
    $stmt->execute([$id]);

    return $stmt->rowCount() > 0;
}
function ajouterPret($pdo, $adherent, $ouvrage, $sortie, $retour) {
    $stmt = $pdo->prepare("INSERT INTO pret
        (id_adherent, id_ouvrage, date_sortie, date_retour_prevue)
        VALUES (?, ?, ?, ?)");

    return $stmt->execute([$adherent, $ouvrage, $sortie, $retour]);
}