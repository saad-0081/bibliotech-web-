<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST'
    || !hash_equals($_SESSION['csrf_token'] ?? '', (string)($_POST['csrf_token'] ?? ''))) {
    exit;
}

$_SESSION = [];
session_destroy();

header('Location: login.php');
exit;