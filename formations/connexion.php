<?php
$hote = "localhost";
$base = "formations";
$utilisateur = "root";
$motdepasse = "";

try {
    $pdo = new PDO("mysql:host=$hote;dbname=$base;charset=utf8mb4", $utilisateur, $motdepasse);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connexion à la base impossible pour le moment");
}
?>