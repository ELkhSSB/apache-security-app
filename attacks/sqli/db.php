<?php
$host = 'localhost';
$db = 'sqli_demo';
$user = 'webuser';
$pass = 'SDFGHJKL'; // ou ton mot de passe MySQL

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Échec connexion DB: " . $conn->connect_error);
}
?>

