<?php
require_once '/var/www/config/db.php';
require_once '/var/www/data/fonctions.php';

$ouvrages = getOuvrages($pdo);

foreach ($ouvrages as $ouvrage) {
    echo htmlspecialchars($ouvrage['titre']) . "<br>";
}