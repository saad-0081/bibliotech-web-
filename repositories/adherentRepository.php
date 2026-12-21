<?php
require_once '/var/www/config/db.php';

function getAllAdherents(): array
{
    global $pdo;

    $stmt = $pdo->query(
        "SELECT * FROM adherent ORDER BY nom ASC"
    );

    return $stmt->fetchAll();
}
