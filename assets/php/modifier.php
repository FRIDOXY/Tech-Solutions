<?php
session_start();

if (!isset($_SESSION["id"])) {
    header("Location: ../../login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: espace.php");
    exit;
}

$prenom = trim($_POST["prenom"] ?? "");
$nom = trim($_POST["nom"] ?? "");
$service = trim($_POST["service"] ?? "");
$identifiant = trim($_POST["identifiant"] ?? "");
$motdepasse = $_POST["motdepasse"] ?? "";

if ($prenom === "" || $nom === "" || $service === "" || $identifiant === "") {
    http_response_code(400);
    exit("Veuillez remplir tous les champs obligatoires.");
}

require "inc/bdd.php";

$identifiantExiste = $pdo->prepare("SELECT id FROM utilisateurs WHERE identifiant = ? AND id != ?");
$identifiantExiste->execute([$identifiant, $_SESSION["id"]]);

if ($identifiantExiste->fetch()) {
    header("Location: espace.php?erreur=identifiant");
    exit;
}

if ($motdepasse !== "") {
    $empreinte = password_hash($motdepasse, PASSWORD_DEFAULT);
    $requete = $pdo->prepare("UPDATE utilisateurs SET prenom = ?, nom = ?, service = ?, identifiant = ?, mot_de_passe = ? WHERE id = ?");
    $requete->execute([$prenom, $nom, $service, $identifiant, $empreinte, $_SESSION["id"]]);
} else {
    $requete = $pdo->prepare("UPDATE utilisateurs SET prenom = ?, nom = ?, service = ?, identifiant = ? WHERE id = ?");
    $requete->execute([$prenom, $nom, $service, $identifiant, $_SESSION["id"]]);
}

$_SESSION["prenom"] = $prenom;
$_SESSION["nom"] = $nom;
$_SESSION["service"] = $service;

header("Location: espace.php?modification=ok");
exit;
