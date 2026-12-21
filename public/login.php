<?php
require_once '/var/www/includes/auth.php';
require_once '/var/www/config/db.php';

if (isset($_SESSION['user_id'])) {
    header('Location: /index.php');
    exit;
}

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)
        || !is_string($password)
        || $password === '') {
        $erreur = 'Veuillez saisir des identifiants valides.';
    } else {
        $stmt = $pdo->prepare(
            'SELECT id_utilisateur, nom, mot_de_passe, role
             FROM utilisateur
             WHERE email = :email'
        );
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['mot_de_passe'])) {
            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id_utilisateur'];
            $_SESSION['nom'] = $user['nom'];
            $_SESSION['role'] = $user['role'];

            header('Location: /index.php');
            exit;
        }

        $erreur = 'Email ou mot de passe incorrect.';
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion - BiblioTech</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <h1>Connexion BiblioTech</h1>

    <?php if ($erreur): ?>
        <p><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="POST">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>

        <label for="password">Mot de passe</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Se connecter</button>
    </form>
</body>
</html>
