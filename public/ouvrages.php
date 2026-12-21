<?php
require_once '/var/www/config/db.php';

function getAllOuvrages(): array
{
    global $pdo;

    $stmt = $pdo->query(
        "SELECT * FROM ouvrage ORDER BY titre ASC"
    );

    return $stmt->fetchAll();
}
