<!-- /var/www/html/apache-security-app/admin/dashboard.php -->
<?php
session_start();
if (!isset($_SESSION['auth'])) {
    header('Location: ../login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Admin - Tableau de bord</title>
</head>
<body>
  <h1>Bienvenue dans l'espace sécurisé</h1>
  <ul>
    <li><a href="modsecurity.php">Règles ModSecurity</a></li>
    <li><a href="logs.php">Voir les logs</a></li>
    <li><a href="config.php">Configuration Apache</a></li>
  </ul>
  <a href="../index.html">⬅ Retour</a>
</body>
</html>

