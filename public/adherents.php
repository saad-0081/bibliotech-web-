<?php
require_once '/var/www/config/db.php';
require_once '/var/www/data/fonctions.php';

$adherents = getAdherents($pdo);

foreach ($adherents as $adherent) {
    echo htmlspecialchars($adherent['nom']) . "<br>";
}