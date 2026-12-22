<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once '/var/www/config/db.php';
require_once '/var/www/data/fonctions.php';
require_once 'header.php';

$adherents = getAdherents($pdo);

foreach ($adherents as $adherent) {
    echo htmlspecialchars($adherent['nom']) . "<br>";
}