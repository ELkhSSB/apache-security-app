<?php include '../nav.php'; ?>
<?php
$correct_user = "admin";
$correct_pass = "1234";
$message = "";
$message_type = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['user'] ?? '';
    $pass = $_POST['pass'] ?? '';
    
    if ($user === $correct_user && $pass === $correct_pass) {
        $message = "✅ Connexion réussie ! Bienvenue " . htmlspecialchars($user);
        $message_type = "success";
    } else {
        $message = "❌ Échec de connexion - Identifiants incorrects";
        $message_type = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Brute Force - Version Vulnérable</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #ff6b6b 0%, #ffa8a8 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            max-width: 500px;
            width: 100%;
        }

        .form-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.2);
            position: relative;
            overflow: hidden;
        }

        .form-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #ff6b6b, #feca57);
        }

        .card-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .security-icon {
            font-size: 4rem;
            margin-bottom: 15px;
            display: block;
            color: #ff6b6b;
            animation: shake 2s infinite;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        .card-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 8px;
        }

        .card-subtitle {
            color: #718096;
            font-size: 0.95rem;
            line-height: 1.4;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #4a5568;
            font-size: 0.9rem;
        }

        .form-input {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #f8fafc;
        }

        .form-input:focus {
            outline: none;
            border-color: #ff6b6b;
            background: white;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(255, 107, 107, 0.15);
        }

        .submit-btn {
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            background: linear-gradient(135deg, #ff6b6b, #ff8e8e);
            color: white;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(255, 107, 107, 0.3);
        }

        .message {
            margin: 20px 0;
            padding: 16px;
            border-radius: 12px;
            font-weight: 500;
            text-align: center;
            transition: all 0.3s ease;
            animation: slideIn 0.5s ease;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .message.success {
            background: linear-gradient(135deg, #48bb78, #68d391);
            color: white;
        }

        .message.error {
            background: linear-gradient(135deg, #f56565, #fc8181);
            color: white;
        }

        .vulnerability-warning {
            margin-top: 25px;
            padding: 20px;
            background: rgba(255, 107, 107, 0.1);
            border-radius: 12px;
            border-left: 4px solid #ff6b6b;
        }

        .vulnerability-warning h4 {
            color: #c53030;
            margin-bottom: 10px;
            font-size: 0.9rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .vulnerability-warning ul {
            list-style: none;
            font-size: 0.85rem;
            color: #718096;
        }

        .vulnerability-warning li {
            margin-bottom: 6px;
            padding-left: 20px;
            position: relative;
        }

        .vulnerability-warning li::before {
            content: '⚠️';
            position: absolute;
            left: 0;
        }

        .nav-links {
            margin-top: 30px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .nav-link {
            display: inline-flex;
            align-items: center;
            padding: 12px 16px;
            text-decoration: none;
            color: #4a5568;
            background: #f7fafc;
            border-radius: 10px;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .nav-link:hover {
            background: #edf2f7;
            transform: translateX(5px);
        }

        .nav-link .icon {
            margin-right: 8px;
        }

        .demo-credentials {
            margin-top: 20px;
            padding: 15px;
            background: rgba(255, 255, 255, 0.7);
            border-radius: 10px;
            border: 1px dashed #ff6b6b;
        }

        .demo-credentials h4 {
            color: #ff6b6b;
            font-size: 0.9rem;
            margin-bottom: 8px;
        }

        .demo-credentials p {
            font-size: 0.85rem;
            color: #4a5568;
            margin: 2px 0;
        }
    </style>
</head>
<body style="padding-top: 70px;">
    <div class="container">
        <div class="form-card">
            <div class="card-header">
                <span class="security-icon">🔓</span>
                <h2 class="card-title">Formulaire Vulnérable</h2>
                <p class="card-subtitle">Aucune protection contre les attaques par brute force</p>
            </div>

            <form method="POST">
                <div class="form-group">
                    <label class="form-label" for="user">Nom d'utilisateur</label>
                    <input type="text" id="user" name="user" class="form-input" 
                           placeholder="Entrez votre nom d'utilisateur" 
                           value="<?= htmlspecialchars($_POST['user'] ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="pass">Mot de passe</label>
                    <input type="password" id="pass" name="pass" class="form-input" 
                           placeholder="Entrez votre mot de passe" required>
                </div>

                <button type="submit" class="submit-btn">
                    🔓 Tentative de connexion
                </button>
            </form>

            <?php if ($message): ?>
                <div class="message <?= $message_type ?>">
                    <?= $message ?>
                </div>
            <?php endif; ?>

            <div class="demo-credentials">
                <h4>🎯 Identifiants de démonstration</h4>
                <p><strong>Utilisateur :</strong> admin</p>
                <p><strong>Mot de passe :</strong> 1234</p>
            </div>

            <div class="vulnerability-warning">
                <h4>⚠️ Vulnérabilités critiques détectées</h4>
                <ul>
                    <li>Aucune limitation du nombre de tentatives</li>
                    <li>Pas de délai entre les tentatives successives</li>
                    <li>Mot de passe extrêmement faible (1234)</li>
                    <li>Absence de journalisation des tentatives</li>
                    <li>Vulnérable aux attaques automatisées</li>
                    <li>Aucune protection CAPTCHA</li>
                </ul>
            </div>

            <div class="nav-links">
                <a href="brute_force_secure.php" class="nav-link">
                    <span class="icon">🔐</span>
                    Accéder à la version sécurisée
                </a>
                <a href="../index.html" class="nav-link">
                    <span class="icon">⬅️</span>
                    Retour au menu principal
                </a>
            </div>
        </div>
    </div>

    <script>
        // Animation d'apparition pour les messages
        document.addEventListener('DOMContentLoaded', function() {
            const message = document.querySelector('.message');
            if (message) {
                message.style.opacity = '0';
                message.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    message.style.transition = 'all 0.5s ease';
                    message.style.opacity = '1';
                    message.style.transform = 'translateY(0)';
                }, 100);
            }

            // Simulation d'attaque pour démonstration
            let attackCount = 0;
            const maxDemoAttacks = 10;
            
            // Compteur de tentatives pour démonstration
            const form = document.querySelector('form');
            form.addEventListener('submit', function(e) {
                attackCount++;
                console.log(`Tentative #${attackCount} - Aucune protection active`);
            });
        });
    </script>
</body>
</html>
