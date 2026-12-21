<?php

function getAllOuvrages(PDO $pdo): array
{
    $stmt = $pdo->query(
        "SELECT * FROM ouvrage ORDER BY titre ASC"
    );

    return $stmt->fetchAll();
}