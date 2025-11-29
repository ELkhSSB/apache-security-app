<?php
session_start();
if (!isset($_SESSION['auth'])) {
    header('Location: ../login.php');
    exit;
}

// Définir les chemins des fichiers log à afficher
$logs = [
    'Brute Force' => '../attacks/brute_force.log',
    // Tu peux en ajouter d'autres ici
    // 'SQLi Logs' => '../attacks/sqli/sqli.log',
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Logs de sécurité</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        pre { background: #111; color: #0f0; padding: 10px; overflow-x: auto; }
        h2 { color: #c0392b; }
    </style>
</head>
<body>
    <h1>📜 Logs de surveillance</h1>
    <p><a href="dashboard.php">⬅ Retour au tableau de bord</a></p>

    <?php foreach ($logs as $titre => $fichier): ?>
        <h2><?= htmlspecialchars($titre) ?></h2>
        <?php if (file_exists($fichier)): ?>
            <pre><?= htmlspecialchars(file_get_contents($fichier)) ?></pre>
        <?php else: ?>
            <p style="color:gray;">Aucun log trouvé pour <?= htmlspecialchars($titre) ?>.</p>
        <?php endif; ?>
    <?php endforeach; ?>
</body>
</html>

