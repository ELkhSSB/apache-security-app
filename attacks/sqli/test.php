<?php
// Affiche toutes les erreurs PHP (pour debug)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$host = 'localhost';
$db = 'sqli_demo';
$user = 'webuser';
$pass = 'SDFGHJKL'; // ton mot de passe root MySQL si tu en as un

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Échec de connexion à la base : " . $conn->connect_error);
} else {
    echo "Connexion réussie à la base de données '$db' !";
}
?>

