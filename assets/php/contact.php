<?php
session_start();


if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../../contact.php");
    exit;
}

$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$message = trim($_POST["message"] ?? "");
$message_type = trim($_POST["type"] ?? "");

if ($name === "" || $email === "" || $message === "" || $message_type === "") {
    http_response_code(400);
    exit("Veuillez remplir tous les champs correctement.");
}

require __DIR__ . "../inc/bdd.php";

$requete = $pdo->prepare(
    "INSERT INTO contact (nom, email, message, type) VALUES (?, ?, ?, ?)"
);
$requete->execute([$name, $email, $message, $message_type]);
header("Location: ../../contact.php?envoye=1");
exit;
