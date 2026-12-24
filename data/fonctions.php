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