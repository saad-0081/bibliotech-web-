<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once '/var/www/config/db.php';
require_once '/var/www/data/fonctions.php';
require_once 'header.php';

$prets = getPrets($pdo);

foreach ($prets as $pret) {
    echo htmlspecialchars($pret['id_pret']) . "<br>";
}