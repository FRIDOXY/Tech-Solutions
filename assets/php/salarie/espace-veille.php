<?php 
session_start();

include __DIR__ . "../inc/infos.php";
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
  </body>
</html>