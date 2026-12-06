<?php
session_start();

if (!isset($_SESSION["id"])) {
    header("Location: ../../login.php");
    exit;
}

if (($_SESSION["role"] ?? "") !== "admin") {
    header("Location: espace.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: boite-reception.php");
    exit;
}

$id = filter_var($_POST["id"] ?? null, FILTER_VALIDATE_INT);
if ($id === false || $id === null || $id < 1) {
    http_response_code(400);
    exit("L'identifiant du message est invalide.");
}

require __DIR__ . "/inc/bdd.php";
$requete = $pdo->prepare("DELETE FROM contact WHERE id = ?");
$requete->execute([$id]);

if ($requete->rowCount() === 0) {
    http_response_code(404);
    exit("Message introuvable.");
}

header("Location: boite-reception.php?supprime=1");
exit;
