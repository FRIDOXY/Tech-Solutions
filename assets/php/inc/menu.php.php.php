<!-- Menu de naviguation pour les fichiers PHP/HTML dans le dossier "Tech-Solutions/assets/php/inc" -->

<header class="site-header">
    <div class="header-inner">
        <nav aria-label="Navigation principale">
            <ul>
                <li><a href="../../../index.php">Accueil</a></li>
                <li><a href="../../../services.php">Nos services</a></li>
                <li><a href="../../../veille.php">Actualités</a></li>
                <li><a href="../../../contact.php">Contact</a></li>
                <li><a href="../../../utilisateurs.php">Équipe</a></li>
                <?php if (isset($_SESSION["id"])) { ?>
                    <li><a href="espace.php">Mon espace</a></li>
                <?php } else { ?>
                    <li><a href="../../../login.php">Connexion</a></li>
                <?php } ?>
            </ul>
        </nav>
        <a href="../../../index.php" class="logo"><img src="https://localhost/Tech-Solutions/assets/img/logo.png" alt="TechSolutions, accueil"></a>
    </div>
</header>