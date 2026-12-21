
<nav>
    <a href="/index.php">Accueil</a>
    <a href="/ouvrages.php">Ouvrages</a>
    <a href="/prets.php">Prêts</a>

    <form action="/logout.php" method="POST">
        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>"
        >
        <button type="submit">Déconnexion</button>
    </form>
</nav>
