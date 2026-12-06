<?php 
session_start();

require __DIR__ . "/../inc/bdd.php";

$requete = $pdo->query("SELECT reference, nom FROM veille ORDER BY date_publication DESC");
$actualites = $requete->fetchAll();

include "../inc/infos.php";
?>

<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <title>TechSolutions : rédiger un article de veille</title>
    <link rel="stylesheet" href="../../css/style.css">
  </head>
  <body>
    <?php include "../inc/menu.php.php.php"; ?>
    <center>
    <h1>Rédiger un article de veille</h1>

<main class="login-page">
        <?php if (($_GET["supprime"] ?? "") === "1") { ?>
            <p>L'article a bien été supprimé.</p>
        <?php } ?>
        <?php if (($_GET["publie"] ?? "") === "1") { ?>
            <p>Votre article a bien été publié.</p>
        <?php } ?>
        <form action="ajout-veille.php" method="post">
            <label for="article-name">Nom de l'article :</label>
            <input type="text" id="article-name" name="article_name" required>
            <label for="redacteur">Rédacteur :</label>
            <input type="text" id="redacteur" name="redacteur" required>
            <label for="article-content">Contenu de l'article :</label>
            <textarea id="article-content" name="article_content" required></textarea>
            <label for="article-date">Date :</label>
            <input type="date" id="article-date" name="article_date" required>
            <input type="submit" value="Publier">
        </form>
    </main>
    </center>
    <section aria-label="Articles publiés">
      <?php foreach ($actualites as $actualite) { ?>
        <article>
          <h2><?php echo htmlspecialchars($actualite["nom"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8"); ?></h2>
          <form action="modifier-article.php" method="post">
            <input type="hidden" name="reference" value="<?php echo htmlspecialchars($actualite["reference"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8"); ?>">
            <button type="submit">Modifier</button>
          </form>
          <form action="action-modifier-article.php" method="post" onsubmit="return confirm('Voulez-vous vraiment supprimer cet article ?');">
            <input type="hidden" name="reference" value="<?php echo htmlspecialchars($actualite["reference"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8"); ?>">
            <input type="hidden" name="action" value="supprimer">
            <button type="submit" class="bouton-supprimer">Supprimer</button>
          </form>
        </article>
      <?php } ?>
    </section>

  </body>
</html>