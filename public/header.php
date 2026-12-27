<nav>
    <h2 class="logo">BiblioTech</h2>

    <a href="index.php">Accueil</a>
    <a href="ouvrages.php">Ouvrages</a>
    <a href="pret.php">Prets</a>
    <a href="adherents.php">Adhérents</a>
    <?php if (estResponsable()): ?><a href="categories.php">Catégories</a><?php endif; ?>
    <form action="logout.php" method="POST">
        <?= champCsrf() ?>
        <button class="logout-btn">Déconnexion</button>
    </form>
</nav>