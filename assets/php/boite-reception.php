<?php
require "inc/bdd.php";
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

include "inc/infos.php";
require "inc/bdd.php";

$requete = $pdo->query("SELECT * FROM contact ORDER BY date_denvoi DESC");
$messages = $requete->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tech - Solutions</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php include "inc/menu.php.php"; ?>

    <main class="users-container">
        <h1>Boîte de réception</h1>
        <br></br>

        <p class="subtitle">Les messages reçus</p>
        <p class="count">Nombre de messages : <?php echo count($messages); ?></p>
        <?php if (($_GET["supprime"] ?? "") === "1") { ?>
            <p>Le message a bien été supprimé.</p>
        <?php } ?>

        <?php if (count($messages) === 0) { ?>
            <p>Aucun message n'a été reçu pour le moment.</p>
        <?php } else { ?>
            <section aria-label="Messages reçus">
                <?php foreach ($messages as $message) { ?>
                    <article class="veille-article">
                        <h2><?php echo htmlspecialchars($message["type"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8"); ?></h2>
                        <p>
                            <strong>Envoyé par :</strong>
                            <?php echo htmlspecialchars($message["nom"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8"); ?>
                            <span>— <strong>Éxpéditeur :</strong>
                                <?php echo htmlspecialchars($message["email"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8"); ?>
                            </span>
                        </p>
                        <p><?php echo nl2br(htmlspecialchars($message["message"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8")); ?></p>
                        <small class="veille-article-id">Envoyé le : <?php echo htmlspecialchars($message["date_denvoi"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8"); ?></small>
                        <form action="supprimer-message.php" method="post" onsubmit="return confirm('Voulez-vous vraiment supprimer ce message ?');">
                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($message["id"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8"); ?>">
                            <button type="submit" class="bouton-supprimer">Supprimer</button>
                        </form>
                    </article>
                <?php } ?>
            </section>
            <?php if (!$messages) { ?>
                <p>Aucun message n'a été reçu pour le moment.</p>
            <?php } ?>
        <?php } ?>
    </main>
<?php include "inc/pied.php"; ?>
</body>
</html>