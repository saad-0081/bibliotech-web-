<?php
$host = getenv('DB_HOST');
$dbname = getenv('DB_NAME');
$user = getenv('DB_USER');
$password = getenv('DB_PASSWORD');

try {
    $pdo = new PDO(
        "pgsql:host=$host;port=5432;dbname=$dbname",
        $user,
        $password
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(503);
    exit("Service temporairement indisponible.");
}

set_exception_handler(function (Throwable $e) {
    error_log((string)$e);
    http_response_code(500);
    exit("Une erreur est survenue. Revenez à la page précédente et réessayez.");
});
