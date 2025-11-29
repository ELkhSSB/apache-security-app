<?php include '../nav.php'; ?>
<?php
require_once 'sqli/db.php';

$message = "";
$message_type = "";
$ip = $_SERVER['REMOTE_ADDR'];
$max_tries = 3;
$block_minutes = 15;

// Vérifier les tentatives échouées dans les dernières minutes
$query = "SELECT COUNT(*) FROM login_attempts WHERE ip = ? AND attempt_time > NOW() - INTERVAL $block_minutes MINUTE AND success = 0";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $ip);
$stmt->execute();
$stmt->bind_result($failed_attempts);
$stmt->fetch();
$stmt->close();

$blocked = $failed_attempts >= $max_tries;
$remaining_time = 0;

// Calculer le temps restant de blocage
if ($blocked) {
    $time_query = "SELECT TIMESTAMPDIFF(MINUTE, MAX(attempt_time), NOW()) as minutes_passed 
                   FROM login_attempts 
                   WHERE ip = ? AND success = 0 
                   AND attempt_time > NOW() - INTERVAL $block_minutes MINUTE";
    $stmt = $conn->prepare($time_query);
    $stmt->bind_param("s", $ip);
    $stmt->execute();
    $stmt->bind_result($minutes_passed);
    $stmt->fetch();
    $stmt->close();
    
    $remaining_time = $block_minutes - $minutes_passed;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$blocked) {
    $user = $_POST['user'] ?? '';
    $pass = $_POST['pass'] ?? '';
    
    // Validation des entrées
    if (empty($user) || empty($pass)) {
        $message = "⚠️ Tous les champs sont obligatoires";
        $message_type = "warning";
    } else {
        // Vérifier les identifiants dans la base de données
        $stmt = $conn->prepare("SELECT * FROM users_ WHERE username_ = ? AND password_ = ?");
        $stmt->bind_param("ss", $user, $pass);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result && $result->num_rows === 1) {
            // Succès : enregistrer la tentative réussie
            $stmt = $conn->prepare("INSERT INTO login_attempts (ip, success, username) VALUES (?, 1, ?)");
            $stmt->bind_param("ss", $ip, $user);
            $stmt->execute();
            $message = "✅ Connexion réussie ! Bienvenue " . htmlspecialchars($user);
            $message_type = "success";
            $failed_attempts = 0; // Réinitialiser le compteur
        } else {
            // Échec : enregistrer la tentative échouée
            $stmt = $conn->prepare("INSERT INTO login_attempts (ip, success, username) VALUES (?, 0, ?)");
            $stmt->bind_param("ss", $ip, $user);
            $stmt->execute();
            $failed_attempts++;
            
            if ($failed_attempts >= $max_tries) {
                $blocked = true;
                $remaining_time = $block_minutes;
                $message = "🚫 Trop de tentatives échouées ! Accès bloqué pendant $block_minutes minutes.";
                $message_type = "error";
            } else {
                $remaining_attempts = $max_tries - $failed_attempts;
                $message = "❌ Tentative échouée #{$failed_attempts}. Il vous reste $remaining_attempts tentative(s).";
                $message_type = "warning";
            }
        }
        $stmt->close();
    }
} elseif ($blocked) {
    $message = "🚫 Accès temporairement bloqué ! Temps restant : $remaining_time minute(s).";
    $message_type = "error";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Brute Force - Version Sécurisée</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #48cae4 0%, #023e8a 100%);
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
            background: linear-gradient(90deg, #48cae4, #023e8a);
        }

        .card-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .security-icon {
            font-size: 4rem;
            margin-bottom: 15px;
            display: block;
            color: #48cae4;
            animation: glow 2s infinite alternate;
        }

        @keyframes glow {
            from { text-shadow: 0 0 20px #48cae4; }
            to { text-shadow: 0 0 30px #48cae4, 0 0 40px #48cae4; }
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

        .security-status {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin: 20px 0;
            padding: 12px;
            background: rgba(72, 202, 228, 0.1);
            border-radius: 10px;
            border: 1px solid rgba(72, 202, 228, 0.3);
        }

        .status-indicator {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #48bb78;
            animation: pulse 2s infinite;
        }

        .status-indicator.blocked {
            background: #f56565;
        }

        @keyframes pulse {
            0% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.2); opacity: 0.7; }
            100% { transform: scale(1); opacity: 1; }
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
            border-color: #48cae4;
            background: white;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(72, 202, 228, 0.15);
        }

        .form-input:disabled {
            background: #f1f5f9;
            color: #94a3b8;
            cursor: not-allowed;
            border-color: #cbd5e0;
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
            background: linear-gradient(135deg, #48cae4, #023e8a);
            color: white;
            position: relative;
            overflow: hidden;
        }

        .submit-btn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(72, 202, 228, 0.3);
        }

        .submit-btn:disabled {
            background: #cbd5e0;
            cursor: not-allowed;
            transform: none;
        }

        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .submit-btn:hover::before {
            left: 100%;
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

        .message.warning {
            background: linear-gradient(135deg, #ed8936, #f6ad55);
            color: white;
        }

        .security-features {
            margin-top: 25px;
            padding: 20px;
            background: rgba(72, 202, 228, 0.1);
            border-radius: 12px;
            border-left: 4px solid #48cae4;
        }

        .security-features h4 {
            color: #2d3748;
            margin-bottom: 15px;
            font-size: 0.9rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 10px;
            font-size: 0.85rem;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #4a5568;
            padding: 8px 0;
        }

        .feature-icon {
            color: #48cae4;
            font-weight: bold;
        }

        .attempts-tracker {
            margin-top: 20px;
            padding: 15px;
            background: rgba(255, 255, 255, 0.7);
            border-radius: 10px;
            border: 1px solid #48cae4;
        }

        .attempts-tracker h4 {
            color: #48cae4;
            font-size: 0.9rem;
            margin-bottom: 10px;
        }

        .progress-bar {
            width: 100%;
            height: 8px;
            background: #e2e8f0;
            border-radius: 4px;
            overflow: hidden;
            margin: 10px 0;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #48bb78, #68d391);
            transition: width 0.3s ease;
            border-radius: 4px;
        }

        .progress-fill.warning {
            background: linear-gradient(90deg, #ed8936, #f6ad55);
        }

        .progress-fill.danger {
            background: linear-gradient(90deg, #f56565, #fc8181);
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

        .countdown {
            font-weight: bold;
            color: #f56565;
            font-size: 1.1em;
        }

        <?php if ($blocked): ?>
        .form-card {
            border: 2px solid #f56565;
        }
        
        .security-icon {
            color: #f56565 !important;
            animation: shake 0.5s infinite;
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        <?php endif; ?>
    </style>
</head>
<body style="padding-top: 70px;">
    <div class="container">
        <div class="form-card">
            <div class="card-header">
                <span class="security-icon"><?= $blocked ? '🔒' : '🔐' ?></span>
                <h2 class="card-title">Formulaire Sécurisé</h2>
                <p class="card-subtitle">Protection avancée contre les attaques par brute force</p>
            </div>

            <div class="security-status">
                <div class="status-indicator <?= $blocked ? 'blocked' : '' ?>"></div>
                <span><?= $blocked ? 'Accès bloqué' : 'Système sécurisé actif' ?></span>
            </div>

            <form method="POST">
                <div class="form-group">
                    <label class="form-label" for="user">Nom d'utilisateur</label>
                    <input type="text" id="user" name="user" class="form-input" 
                           placeholder="Entrez votre nom d'utilisateur" 
                           value="<?= htmlspecialchars($_POST['user'] ?? '') ?>" 
                           <?= $blocked ? 'disabled' : '' ?> required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="pass">Mot de passe</label>
                    <input type="password" id="pass" name="pass" class="form-input" 
                           placeholder="Entrez votre mot de passe" 
                           <?= $blocked ? 'disabled' : '' ?> required>
                </div>

                <button type="submit" class="submit-btn" <?= $blocked ? 'disabled' : '' ?>>
                    <?= $blocked ? '🔒 Accès bloqué' : '🔐 Connexion sécurisée' ?>
                </button>
            </form>

            <?php if ($message): ?>
                <div class="message <?= $message_type ?>">
                    <?= $message ?>
                    <?php if ($blocked && $remaining_time > 0): ?>
                        <div class="countdown" id="countdown">
                            Déblocage dans : <span id="timer"><?= $remaining_time ?></span> minute(s)
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <div class="attempts-tracker">
                <h4>📊 Suivi des tentatives (IP: <?= htmlspecialchars($ip) ?>)</h4>
                <div class="progress-bar">
                    <?php 
                    $progress = ($failed_attempts / $max_tries) * 100;
                    $progress_class = '';
                    if ($progress >= 100) $progress_class = 'danger';
                    elseif ($progress >= 66) $progress_class = 'warning';
                    ?>
                    <div class="progress-fill <?= $progress_class ?>" style="width: <?= min($progress, 100) ?>%"></div>
                </div>
                <p style="font-size: 0.85rem; color: #4a5568;">
                    Tentatives échouées : <?= $failed_attempts ?>/<?= $max_tries ?>
                    <?php if (!$blocked): ?>
                        | Tentatives restantes : <?= $max_tries - $failed_attempts ?>
                    <?php endif; ?>
                </p>
            </div>

            <div class="security-features">
                <h4>🛡️ Mesures de sécurité actives</h4>
                <div class="feature-grid">
                    <div class="feature-item">
                        <span class="feature-icon">✓</span>
                        <span>Limite de <?= $max_tries ?> tentatives</span>
                    </div>
                    <div class="feature-item">
                        <span class="feature-icon">✓</span>
                        <span>Blocage <?= $block_minutes ?>min</span>
                    </div>
                    <div class="feature-item">
                        <span class="feature-icon">✓</span>
                        <span>Journalisation complète</span>
                    </div>
                    <div class="feature-item">
                        <span class="feature-icon">✓</span>
                        <span>Requêtes préparées</span>
                    </div>
                    <div class="feature-item">
                        <span class="feature-icon">✓</span>
                        <span>Suivi par IP</span>
                    </div>
                    <div class="feature-item">
                        <span class="feature-icon">✓</span>
                        <span>Validation stricte</span>
                    </div>
                </div>
            </div>

            <div class="nav-links">
                <a href="brute_force.php" class="nav-link">
                    <span class="icon">🔓</span>
                    Comparer avec la version vulnérable
                </a>
                <a href="../index.html" class="nav-link">
                    <span class="icon">⬅️</span>
                    Retour au menu principal
                </a>
            </div>
        </div>
    </div>

    <script>
        // Compte à rebours pour le déblocage
        <?php if ($blocked && $remaining_time > 0): ?>
        let timeLeft = <?= $remaining_time * 60 ?>; // Convertir en secondes
        
        function updateCountdown() {
            const minutes = Math.floor(timeLeft / 60);
            const seconds = timeLeft % 60;
            const timer = document.getElementById('timer');
            
            if (timer) {
                timer.textContent = `${minutes}:${seconds.toString().padStart(2, '0')}`;
            }
            
            if (timeLeft <= 0) {
                location.reload(); // Recharger la page quand le temps est écoulé
            } else {
                timeLeft--;
                setTimeout(updateCountdown, 1000);
            }
        }
        
        updateCountdown();
        <?php endif; ?>

        // Animation des éléments
        document.addEventListener('DOMContentLoaded', function() {
            // Animation des messages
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

            // Animation de la barre de progression
            const progressFill = document.querySelector('.progress-fill');
            if (progressFill) {
                const width = progressFill.style.width;
                progressFill.style.width = '0%';
                setTimeout(() => {
                    progressFill.style.width = width;
                }, 300);
            }

            // Effet de focus pour les inputs
            const inputs = document.querySelectorAll('.form-input:not(:disabled)');
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.style.transform = 'scale(1.02)';
                });
                
                input.addEventListener('blur', function() {
                    this.parentElement.style.transform = 'scale(1)';
                });
            });
        });
    </script>
</body>
</html>
