<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit;
}

$_SESSION = [];
session_destroy();

header('Location: login.php');
exit;