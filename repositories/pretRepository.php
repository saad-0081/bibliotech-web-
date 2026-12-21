<?php
require_once '/var/www/config/db.php';

function getAllPrets(): array
{
    global $pdo;

    $sql = "
        SELECT
            p.id_pret,
            a.nom,
            a.prenom,
            o.titre,
            p.date_sortie,
            p.date_retour_prevue,
            p.date_retour_reelle
        FROM pret p
        INNER JOIN adherent a
            ON p.id_adherent = a.id_adherent
        INNER JOIN ouvrage o
            ON p.id_ouvrage = o.id_ouvrage
        ORDER BY p.date_sortie DESC
    ";

    $stmt = $pdo->query($sql);

    return $stmt->fetchAll();
}
