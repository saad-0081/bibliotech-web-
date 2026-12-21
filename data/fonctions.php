<?php

function getOuvrages($pdo) {
    return $pdo->query("SELECT * FROM ouvrage")->fetchAll();
}

function getPrets($pdo) {
    return $pdo->query("SELECT * FROM pret")->fetchAll();
}

function getAdherents($pdo) {
    return $pdo->query("SELECT * FROM adherent")->fetchAll();
}