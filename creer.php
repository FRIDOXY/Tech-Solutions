<?php session_start(); ?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <title>TechSolutions : ajouter un utilisateur</title>
    <link rel="stylesheet" href="assets/css/style.css">
  </head>
  <body>
    <?php include "assets/php/inc/menu.php"; ?>
    <center>
    <h1>Ajouter un utilisateur</h1>
    

<main class="login-page">
        <!-- 
         if (($_GET["erreur"] ?? "") === "identifiant") { ?>
            <p class="erreur">Cet identifiant est déjà utilisé.</p>
         !-->
        <form action="assets/php/ajouter.php" method="post">
            <label for="prenom">Prénom :</label>
            <input type="text" id="prenom" name="prenom" required>
            <label for="nom">Nom :</label>
            <input type="text" id="nom" name="nom" required>
            <label for="service">Service :</label>
            <input type="text" id="service" name="service" required>
            <label for="identifiant">Identifiant :</label>
            <input type="text" id="identifiant" name="identifiant" required>
            <label for="motdepasse">Mot de passe de départ :</label>
            <input type="password" id="motdepasse" name="motdepasse" required>
            <label for="role">Rôle :</label>
            <select id="role" name="role" required>
                <option value="user">Salarié</option>
                <option value="admin">Administrateur</option>
            </select>
            <input type="submit" value="Ajouter">
        </form>
    </main>
    </center>
  </body>
</html>