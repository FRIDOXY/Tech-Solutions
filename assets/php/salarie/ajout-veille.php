<?php
session_start();


if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: espace-veille.php");
    exit;
}

$article_name = trim($_POST["article_name"] ?? "");
$redacteur = trim($_POST["redacteur"] ?? "");
$article_content = trim($_POST["article_content"] ?? "");
$article_date = trim($_POST["article_date"] ?? "");

if ($article_name === "" || $redacteur === "" || $article_content === "" || $article_date === "") {
    http_response_code(400);
    exit("Veuillez remplir tous les champs correctement.");
}

$date = DateTimeImmutable::createFromFormat("!Y-m-d", $article_date);
if ($date === false || $date->format("Y-m-d") !== $article_date) {
    http_response_code(400);
    exit("La date de l'article est invalide.");
}

require __DIR__ . "/../inc/bdd.php";

$alphabet = "abcdefghijklmnopqrstuvwxyz0123456789";
$requete = $pdo->prepare(
    "INSERT INTO veille (reference, nom, redacteur, contenu, date_publication) VALUES (?, ?, ?, ?, ?)"
);

for ($attempt = 0; $attempt < 5; $attempt++) {
    $reference = "";
    for ($index = 0; $index < 9; $index++) {
        $reference .= $alphabet[random_int(0, strlen($alphabet) - 1)];
    }

    try {
        $requete->execute([$reference, $article_name, $redacteur, $article_content, $article_date]);
        break;
    } catch (PDOException $exception) {
        $duplicateReference = $exception->getCode() === "23000"
            && (int) ($exception->errorInfo[1] ?? 0) === 1062;
        if (!$duplicateReference || $attempt === 4) {
            throw $exception;
        }
    }
}

header("Location: espace-veille.php?publie=1");
exit;
