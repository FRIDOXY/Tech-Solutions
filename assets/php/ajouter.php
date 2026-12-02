<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../../creer.php");
    exit;
}
// Conversion des input id avec les chaines de caractères de la database.
$identifiant = trim($_POST["identifiant"] ?? "");
$motdepasse = $_POST["motdepasse"] ?? "";
$prenom = trim($_POST["prenom"] ?? "");
$nom = trim($_POST["nom"] ?? "");
$service = trim($_POST["service"] ?? "");
$role = $_POST["role"] ?? "";


// Vérification des champs
if ($identifiant === "" || $motdepasse === "" || $prenom === "" || $nom === "" || $service === "" || !in_array($role, ["user", "admin"], true)) {
    http_response_code(400);
    exit("Veuillez remplir tous les champs correctement.");
}

require __DIR__ . "/inc/bdd.php";

// Cet identifiant est-il déjà pris ?
$requete = $pdo->prepare("SELECT id FROM utilisateurs WHERE identifiant = ?");
$requete->execute([$identifiant]);
$existant = $requete->fetch();

// S'il est libre : on range le compte, avec l'empreinte du mot de passe, et on revient à la liste
if ($existant) {
    header("Location: ../../creer.php?erreur=identifiant");
    exit;
}

// Insertion du compte dans la base de données et hash du password
$empreinte = password_hash($motdepasse, PASSWORD_DEFAULT);
$requete = $pdo->prepare("INSERT INTO utilisateurs (identifiant, mot_de_passe, prenom, nom, service, role) VALUES (?, ?, ?, ?, ?, ?)");
$requete->execute([$identifiant, $empreinte, $prenom, $nom, $service, $role]);
header("Location: ../../utilisateurs.php");
exit;
?>
