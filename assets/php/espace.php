<?php
session_start();

// Page réservée aux personnes connectées
if (!isset($_SESSION["id"])) {
    header("Location: ../../login.php");
    exit;
}

include "inc/infos.php";
require "inc/bdd.php";

$requete = $pdo->prepare("SELECT prenom, nom, service, identifiant, role FROM utilisateurs WHERE id = ?");
$requete->execute([$_SESSION["id"]]);
$utilisateur = $requete->fetch();

if (!$utilisateur) {
    header("Location: inc/deconnect.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <title>TechSolutions : mon espace</title>
    <link rel="stylesheet" href="../css/style.css">
  </head>
  <body>
    <?php include "inc/menu.php.php"; ?>
    <center>
    <h1>Mon espace</h1>
    <p class="slogan">Bonjour <?php echo $_SESSION["prenom"] . " " . $_SESSION["nom"]; ?> !</p>

    <p>Service : <?php echo $_SESSION["service"]; ?></p>
    <p>Rôle : <?php echo $_SESSION["role"]; ?></p>

    <?php if (($_GET["modification"] ?? "") === "ok ") { ?>
      <p class="succes">Vos informations ont été mises à jour.</p>
    <?php } ?>
    <?php if (($_GET["erreur"] ?? "") === "identifiant") { ?>
      <p class="erreur">Cet identifiant est déjà utilisé.</p>
    <?php } ?>

    <!-- Formulaire de modification des informations personnelles -->
    <h2>Modifier mes informations</h2>
    <form action="modifier.php" method="post">
      <label for="prenom">Prénom :</label>
      <input type="text" id="prenom" name="prenom" value="<?php echo htmlspecialchars($utilisateur["prenom"]); ?>" required>
      <label for="nom">Nom :</label>
      <input type="text" id="nom" name="nom" value="<?php echo htmlspecialchars($utilisateur["nom"]); ?>" required>
      <label for="service">Service :</label>
      <input type="text" id="service" name="service" value="<?php echo htmlspecialchars($utilisateur["service"]); ?>" required>
      <label for="identifiant">Identifiant :</label>
      <input type="text" id="identifiant" name="identifiant" value="<?php echo htmlspecialchars($utilisateur["identifiant"]); ?>" required>
      <label for="motdepasse">Nouveau mot de passe (facultatif) :</label>
      <input type="password" id="motdepasse" name="motdepasse">
      <input type="submit" value="Enregistrer">
    </form>


    <br></br>
    <p><a href="boite-reception.php">Boîte de réception</a></p>
    <?php if ($_SESSION["role"] == "admin") { ?>
    <p><a href="../../utilisateurs.php">Gérer les utilisateurs</a></p>
    <?php } ?>
    <p><a href="inc/deconnect.php">Se déconnecter</a></p>
    <br></br>

    <?php if (in_array($_SESSION["role"], ["admin", "redacteur"])) { ?>
    <p><a href="salarie/espace-veille.php">Gérer les articles de veille technologique</a></p>
    <?php } ?>

  </center>
    <?php include "inc/pied.php"; ?>
  </body>
</html>