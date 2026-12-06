<?php
session_start();

if (!isset($_SESSION["id"])) {
    header("Location: ../../login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: espace-veille.php");
    exit;
}

$reference = trim($_POST["reference"] ?? "");
if ($reference === "") {
    http_response_code(400);
    exit("La référence de l'article est manquante.");
}

require __DIR__ . "/../inc/bdd.php";
$requete = $pdo->prepare(
    "SELECT reference, nom, redacteur, contenu, date_publication
    FROM veille
    WHERE reference = ?"
);
$requete->execute([$reference]);
$actualite = $requete->fetch();

if (!$actualite) {
    http_response_code(404);
    exit("Article introuvable.");
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tech - Solutions - Connexion / Inscription</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body>
    <?php include "../inc/menu.php"; ?>
<main class="login-page">
    <h2>Modifier un article de veille</h2>
    <form action="action-modifier-article.php" method="post">
        <input type="hidden" name="reference" value="<?php echo htmlspecialchars($actualite["reference"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8"); ?>">
        <label for="article-name">Nom de l'article :</label>
        <input type="text" id="article-name" name="article_name" value="<?php echo htmlspecialchars($actualite["nom"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8"); ?>" required>
        <label for="redacteur">Rédacteur :</label>
        <input type="text" id="redacteur" name="redacteur" value="<?php echo htmlspecialchars($actualite["redacteur"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8"); ?>" required>
        <label for="article-content">Contenu de l'article :</label>
        <textarea id="article-content" name="article_content" required><?php echo htmlspecialchars($actualite["contenu"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8"); ?></textarea>
        <label for="article-date">Date :</label>
        <input type="date" id="article-date" name="article_date" value="<?php echo htmlspecialchars($actualite["date_publication"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8"); ?>" required>
        <input type="submit" value="Modifier">
    </form>
</main>