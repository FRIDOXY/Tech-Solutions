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

if (($_POST["action"] ?? "") === "supprimer") {
    if ($reference === "") {
        http_response_code(400);
        exit("La référence de l'article est manquante.");
    }

    require __DIR__ . "/../inc/bdd.php";
    $requete = $pdo->prepare("DELETE FROM veille WHERE reference = ?");
    $requete->execute([$reference]);

    if ($requete->rowCount() === 0) {
        http_response_code(404);
        exit("Article introuvable.");
    }

    header("Location: espace-veille.php?supprime=1");
    exit;
}

$article_name = trim($_POST["article_name"] ?? "");
$redacteur = trim($_POST["redacteur"] ?? "");
$article_content = trim($_POST["article_content"] ?? "");
$article_date = trim($_POST["article_date"] ?? "");

if ($reference === "" || $article_name === "" || $redacteur === "" || $article_content === "" || $article_date === "") {
    http_response_code(400);
    exit("Veuillez remplir tous les champs obligatoires.");
}

$date = DateTimeImmutable::createFromFormat("!Y-m-d", $article_date);
if ($date === false || $date->format("Y-m-d") !== $article_date) {
    http_response_code(400);
    exit("La date de l'article est invalide.");
}

require __DIR__ . "/../inc/bdd.php";
$requete = $pdo->prepare("UPDATE veille SET nom = ?, redacteur = ?, contenu = ?, date_publication = ? WHERE reference = ?");
$requete->execute([$article_name, $redacteur, $article_content, $article_date, $reference]);

if ($requete->rowCount() === 0) {
    $verification = $pdo->prepare("SELECT 1 FROM veille WHERE reference = ?");
    $verification->execute([$reference]);
    if (!$verification->fetch()) {
        http_response_code(404);
        exit("Article introuvable.");
    }
}

header("Location: espace-veille.php?modifie=1");
exit;
