<?php
require "assets/php/inc/bdd.php";
session_start();

// Page réservée aux personnes connectées...
if (!isset($_SESSION["id"])) {
    header("Location: connexion.php");
    exit;
}
// ... et, parmi elles, à l'administrateur
if ($_SESSION["role"] != "admin") {
    header("Location: espace.php");
    exit;
}

include "assets/php/inc/infos.php";

$requete = $pdo->query(
    "SELECT reference, nom, redacteur, contenu, date_publication
    FROM veille
    ORDER BY date_publication DESC, id DESC"
);
$actualites = $requete->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tech - Solutions</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include "assets/php/inc/menu.php"; ?>

    <main class="users-container">
        <h1>Veille Technologique</h1>
        <p class="subtitle">Les actualités du secteur</p>
        <p class="count">Nombre d'actualités : <?php echo count($actualites); ?></p>

        <?php if (count($actualites) === 0) { ?>
            <p>Aucune actualité n'a été publiée pour le moment.</p>
        <?php } else { ?>
            <section aria-label="Actualités publiées">
                <?php foreach ($actualites as $actualite) { ?>
                    <article class="veille-article">
                        <h2><?php echo htmlspecialchars($actualite["nom"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8"); ?></h2>
                        <p>
                            <strong>Publié le :</strong>
                            <?php echo date("d/m/Y", strtotime($actualite["date_publication"])); ?>
                            <span>— <strong>Rédacteur :</strong>
                                <?php echo htmlspecialchars($actualite["redacteur"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8"); ?>
                            </span>
                        </p>
                        <p><?php echo nl2br(htmlspecialchars($actualite["contenu"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8")); ?></p>
                        <small class="veille-article-id">ID : <?php echo htmlspecialchars($actualite["reference"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8"); ?></small>
                    </article>
                <?php } ?>
            </section>
        <?php } ?>
    </main>

    <?php include "assets/php/inc/pied.php"; ?>
</body>
</html>