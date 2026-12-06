# Projet TechSolution

Les fichiers n'ont pas étés push à la fin de chaque modification.

## Langages utilisés :

* HTML
* CSS
* PHP


# ATTENTION, GitHub ne permet pas de poster le login dans la page bdd.php !


---------------------------------------------------------------------------------------------------------------------------------

# Documentation d'utilisation :

Structure du site pour un utilisateur non connecté :

|-Tech-Solutions/
|-index.php
|-services.php
|-veille.php
|-contact.php
|-login.php

Toutes les autres pages ne sont accessible pour les utilisateurs connectés, et aux administrateur.

# La fonction seulement aux utilisateurs connectés :

if (!isset($_SESSION["role"])) {
    header("Location: login.php");
    exit;
}

On peut retrouver cette fonction dans les pages php reservé aux personnes connectés. Sinon redirection vers login.php pour se connecter.

# La fonction seulement aux administrateur :

<?php if ($_SESSION["role"] == "admin") { ?>

// CODE html

<?php }>

Cette fonction est présente quand l'utilisateur est un administrateur. Par exemple pour supprimer un utilisateur via la page php, ou alors l'accesibilité à un bouton "ajouter un utilisateur" sur la page.


---------------------------------------------------------------------------------------------------------------------------------

## @ BOISSEAU Evan