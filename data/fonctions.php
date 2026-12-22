<?php

function getOuvrages($pdo) {
    $stmt = $pdo->prepare("SELECT * FROM ouvrage");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getPrets($pdo) {
    return $pdo->query("SELECT * FROM pret")->fetchAll();
}

function getAdherents($pdo) {
    return $pdo->query("SELECT * FROM adherent")->fetchAll();
}