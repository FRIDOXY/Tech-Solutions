<!-- Connexion à la base de données MySQL techsolutions -->

<?php
$pdo = new PDO($bdd, $user, $password);

// Les lignes lues dans la base seront rangées avec le nom des colonnes
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
?>