
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - BiblioTech</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-page">

    <div class="login-container">
        <h1>BiblioTech</h1>
        <p>Connexion à votre espace</p>

        <form action="login.php" method="POST">
            <label for="email">Adresse email</label>
            <input
                type="email"
                id="email"
                name="email"
                placeholder="Votre email"
                required
            >

            <label for="password">Mot de passe</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Votre mot de passe"
                required
            >

            <button type="submit">Se connecter</button>
        </form>
    </div>

</body>
</html>
