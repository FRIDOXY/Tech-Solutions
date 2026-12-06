<?php include "assets/php/inc/infos.php"?>
<?php include "assets/php/inc/bdd.php"?>
<?php session_start();?>
<?php
    $requete = $pdo->query(
        "SELECT reference, nom, redacteur, contenu, date_publication
        FROM veille
        ORDER BY date_publication DESC, id DESC
        LIMIT 3"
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
    <center>
        <h1>Bienvenue sur TechSolutions</h1>
        <p>Vous pouvez découvrir le plan du site internet ci dessous :</p>
    </center>
    <br></br>
    <br></br>
    <br></br>   
    <table width="100%">
        <tr>
            <td class="table-gauche"><center><h2><a href="services.php">Découvre nos services</a></h2>
            <img src="assets/img/log-services.png" class="logo-index"></center></td>
            <td class="table-droite"><center><h2><a href="veille.php">Découvrez l'actualité</a></h2>
            <img src="assets/img/story.png" class="logo-index"></center></td>
        </tr>
        <br></br>
        <br></br>
        <tr>
            <td class="table-gauche"><center><h2><a href="contact.php">Contactez nous</a></h2>
            <img src="assets/img/contact.png" class="logo-index"></center></td>
            <td class="table-droite"><center><h2><a href="login.php">Connexion / Inscription</a></h2>
            <img src="assets/img/login.png" class="logo-index"></center></td>
        </tr>
    </table>
<center>
    <h1>Découvrez l'entreprise :</h1>
        <p>TechSoultions est une entreprise dans le secteur de l'informatique.</p>
        <p><center><?php echo "Nous sommes situés au : " . $adresse . ","; ?></center></p>
        <p><center><?php echo "et joignable au : " . $telephone; ?></center></p>
</center>
<br></br>
<br></br>
<h1><center>Découvrez les nouveautés ainsi que nos offres !</center></h1>
<br></br>
<br></br>
<section class="home-news" aria-labelledby="home-news-title">
        <h1 id="home-news-title">Découvrez nos nouveautés et nos offres</h1>
        <p class="home-news-intro">Besoin d’un coup de main avec votre matériel informatique ? Découvrez nos services et parlons de votre projet.</p>
        <?php if (!$actualites) { ?>
            <p>Aucune actualité n'a été publiée pour le moment.</p>
        <?php } else { ?>
            <div class="news-carousel" role="region" aria-label="Les trois dernières actualités" tabindex="0">
                <?php foreach ($actualites as $actualite) { ?>
                    <article class="news-card">
                        <div class="news-card-content">
                            <h2><?php echo htmlspecialchars($actualite["nom"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8"); ?></h2>
                            <p>
                                <strong>Publié le :</strong>
                                <?php echo date("d/m/Y", strtotime($actualite["date_publication"])); ?>
                                <br>
                                <strong>Rédacteur :</strong>
                                <?php echo htmlspecialchars($actualite["redacteur"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8"); ?>
                            </p>
                            <p><?php echo nl2br(htmlspecialchars($actualite["contenu"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8")); ?></p>
                            <a href="veille.php">En savoir plus</a>
                        </div>
                    </article>
                <?php } ?>
            </div>
        <?php } ?>
    </section>
<?php include "assets/php/inc/pied.php"; ?>
</body>
</html>