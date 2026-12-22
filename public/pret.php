<?php
require_once '/var/www/config/db.php';
require_once '/var/www/data/fonctions.php';

$prets = getPrets($pdo);

foreach ($prets as $pret) {
    echo $pret['id_pret'] . "<br>";
}