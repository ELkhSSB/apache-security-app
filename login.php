<!-- /var/www/html/apache-security-app/login.php -->
<?php
session_start();
$login = 'admin';
$password = '1234';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['username'] === $login && $_POST['password'] === $password) {
        $_SESSION['auth'] = true;
        header('Location: admin/dashboard.php');
        exit;
    } else {
        $error = "Identifiants invalides.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Connexion Admin</title>
</head>
<body>
  <h2>Connexion à l'espace admin</h2>
  <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
  <form method="POST">
    <input type="text" name="username" placeholder="Nom d'utilisateur"><br>
    <input type="password" name="password" placeholder="Mot de passe"><br>
    <input type="submit" value="Connexion">
  </form>
</body>
</html>

