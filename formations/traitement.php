<?php
// Fichier de connexion
require "connexion.php";

// Vérification de méthode
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit;
}

// Vérification d'espaces inutiles entre les mots
$prenom  = trim($_POST["prenom"] ?? "");
$ville   = trim($_POST["ville"] ?? "");
$niveau  = trim($_POST["niveau"] ?? "");
$attente = $_POST["attente"] ?? "";

// Vérification des champs obligatoires
 $erreurs = [];
if ($prenom == "" || $ville == "" || $niveau == "") {
    $erreurs[] = "Les questions obligatoires sont vides.";
}

// Vérification du nombre de caractères
if (mb_strlen($prenom) > 80 || mb_strlen($ville) > 80 || mb_strlen($niveau) > 80) {
    $erreurs[] = "Nombre de caractères élevé.";
}

// Envoi à la base
$enregistre = false;
if( count ($erreurs) === 0 ){
    $requete = $pdo->prepare(
        "INSERT INTO reponses (prenom, ville, niveau, attente) VALUES (?, ?, ?, ?)"
    );
    $requete->execute([$prenom, $ville, $niveau, $attente]);
    $enregistre = true;
}
?>
 
 <!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultat de l'envoi</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="carte">
        <?php if ($enregistre) { ?>
            <h1>Merci ! <?= htmlspecialchars($prenom) ?>.</h1>
            <div class="succes">Vos réponses ont été bien enregistrées.</div>
        <?php } else { ?>
            <h1>Oups !</h1>
            <div class="erreur">
                <?php foreach ($erreurs as $erreur) { ?>
                    <p><?= htmlspecialchars($erreur) ?></p>
                <?php } ?>
            </div>
        <?php } ?>
    </main>
</body>
</html>