<?php
require_once __DIR__ . '/db.php';

$nombre = $pdo->query("SELECT COUNT(*) FROM ouvrage")->fetchColumn();

echo "Connexion PDO ok - ouvrages : " . $nombre . PHP_EOL;