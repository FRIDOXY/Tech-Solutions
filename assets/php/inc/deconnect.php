<!-- Déconnexion de l'utilisateur et redirection vers la page d'accueil "index.php" -->

<?php
session_start();
session_destroy();
header("Location: ../../../index.php");
exit;